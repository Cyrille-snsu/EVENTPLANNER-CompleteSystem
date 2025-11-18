<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::all();
        return view('admin.packages.index', compact('packages'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|integer',
            'category' => 'required',
            'description' => 'required',
            'image' => 'nullable',
            'inclusions' => 'nullable',
            'status' => 'required',
        ]);
        $data['inclusions'] = array_map('trim', explode(',', $data['inclusions'] ?? ''));
        if (empty($data['image'])) $data['image'] = '';
        Package::create($data);
        return redirect()->route('admin.packages.index')->with('success', 'Package added!');
    }

    public function update(Request $request, Package $package)
    {
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|integer',
            'category' => 'required',
            'description' => 'required',
            'image' => 'nullable',
            'inclusions' => 'nullable',
            'status' => 'required',
        ]);
        $data['inclusions'] = array_map('trim', explode(',', $data['inclusions'] ?? ''));
        if (empty($data['image'])) $data['image'] = '';
        $package->update($data);
        return redirect()->route('admin.packages.index')->with('success', 'Package updated!');
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return redirect()->route('admin.packages.index')->with('success', 'Package deleted!');
    }
}
