<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Customer;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::orderBy('id')->paginate(10);

        return view('cms.customer.index', compact('customers'));
    }

    public function create()
    {
        return view('cms.customer.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'img_alt' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['image'] = $this->storeCustomerImage($request);

        Customer::create($validated);

        return redirect()->route('customer.index')->with('success', 'Customer created successfully.');
    }

    public function edit(string $id)
    {
        $customer = Customer::findOrFail($id);

        return view('cms.customer.edit', compact('customer'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'img_alt' => ['nullable', 'string', 'max:255'],
        ]);

        $customer = Customer::findOrFail($id);
        $validated['image'] = $this->storeCustomerImage($request, $customer->image);
        $customer->update($validated);

        return redirect()->route('customer.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()->route('customer.index')->with('success', 'Customer deleted successfully.');
    }

    protected function storeCustomerImage(Request $request, ?string $currentImage = null): ?string
    {
        if ($request->hasFile('image_file')) {
            $imageFile = $request->file('image_file');
            $directory = public_path('uploads/customer');

            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $extension = $imageFile->getClientOriginalExtension();
            $filename = Str::slug($request->name ?: pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME));

            if (blank($filename)) {
                $filename = 'customer-image';
            }

            $filename .= '-' . now()->format('YmdHis') . '.' . $extension;

            $imageFile->move($directory, $filename);

            if ($currentImage && Str::startsWith($currentImage, 'uploads/customer/')) {
                $oldImagePath = public_path($currentImage);

                if (File::exists($oldImagePath)) {
                    File::delete($oldImagePath);
                }
            }

            return 'uploads/customer/' . $filename;
        }

        return $currentImage;
    }
}
