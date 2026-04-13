<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VendorController extends Controller
{
     /**
      * Inject dependencies.
      */
    public function __construct(
        private FileUploadService $fileUpload
     ) {}

     /**
      * Display a listing of vendors.
      */
    public function index(Request $request)
     {
         $vendors = Vendor::query()
             ->orderBy('sort_order')
             ->orderBy('name')
             ->paginate(15);

        return inertia('Admin/Catalog/Vendors/Index', [
             'vendors' => $vendors,
         ]);
     }

     /**
      * Show the form for creating a new vendor.
      */
    public function create()
     {
        return inertia('Admin/Catalog/Vendors/Create');
     }

     /**
      * Store a newly created vendor in storage.
      */
    public function store(Request $request)
     {
         $validated = $request->validate([
             'name' => 'required|string|max:255',
             'code' => 'required|string|max:50',
             'slug' => 'nullable|string|max:255',
             'description' => 'nullable|string',
             'website' => 'nullable|url|max:255',
             'logo_url' => 'nullable|url|max:255',
             'is_active' => 'boolean',
             'sort_order' => 'nullable|integer',
         ]);

        if (empty($validated['slug'])) {
             $validated['slug'] = \Str::slug($validated['name']);
         }

         $vendor = Vendor::create($validated);

        return redirect()->route('admin.catalog.vendors.index')
             ->with('success', 'Vendor created successfully.');
     }

     /**
      * Display the specified vendor.
      */
    public function show(Vendor $vendor)
     {
        return inertia('Admin/Catalog/Vendors/Show', [
             'vendor' => $vendor->load('courses'),
         ]);
     }

     /**
      * Show the form for editing the specified vendor.
      */
    public function edit(Vendor $vendor)
     {
        return inertia('Admin/Catalog/Vendors/Edit', [
             'vendor' => $vendor,
         ]);
     }

     /**
      * Update the specified vendor in storage.
      */
    public function update(Request $request, Vendor $vendor)
     {
         $validated = $request->validate([
             'name' => 'required|string|max:255',
             'code' => 'required|string|max:50',
             'slug' => 'nullable|string|max:255',
             'description' => 'nullable|string',
             'website' => 'nullable|url|max:255',
             'logo_url' => 'nullable|url|max:255',
             'is_active' => 'boolean',
             'sort_order' => 'nullable|integer',
         ]);

        if (empty($validated['slug'])) {
             $validated['slug'] = \Str::slug($validated['name']);
         }

         $vendor->update($validated);

        return redirect()->route('admin.catalog.vendors.index')
             ->with('success', 'Vendor updated successfully.');
     }

     /**
      * Remove the specified vendor from storage.
      */
    public function destroy(Vendor $vendor)
     {
         $vendor->delete();

        return redirect()->route('admin.catalog.vendors.index')
             ->with('success', 'Vendor deleted successfully.');
     }

     /**
      * Remove the vendor logo.
      */
    public function removeLogo(Vendor $vendor)
     {
         if ($vendor->logo_url) {
             // Use FileUploadService to delete by URL
             $this->fileUpload->deleteByUrl($vendor->logo_url, 'public');

             $vendor->update(['logo_url' => null]);
         }

        return redirect()->route('admin.catalog.vendors.index')
             ->with('success', 'Vendor logo removed successfully.');
     }
}
