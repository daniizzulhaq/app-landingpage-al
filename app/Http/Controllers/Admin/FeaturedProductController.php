<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FeaturedProductRequest;
use App\Models\FeaturedProduct;
use App\Services\ImageService;
use App\Support\Html;
use Illuminate\Http\Request;

class FeaturedProductController extends Controller
{
    public function __construct(private ImageService $images) {}

    public function index(Request $request)
    {
        return view('admin.featured-products.index', [
            'products' => FeaturedProduct::query()
                ->when($request->filled('q'), fn ($q) => $q->where('judul', 'like', '%'.$request->string('q').'%'))
                ->when(in_array($request->input('status'), ['draft', 'published'], true), fn ($q) => $q->where('status', $request->input('status')))
                ->ordered()->paginate(15)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.featured-products.form', ['product' => new FeaturedProduct(['status' => 'draft', 'urutan' => 0])]);
    }

    public function store(FeaturedProductRequest $request)
    {
        $data = $this->payload($request);
        $data['foto'] = $request->hasFile('foto') ? $this->images->store($request->file('foto'), 'featured-products') : null;
        FeaturedProduct::create($data);

        return redirect()->route('admin.featured-products.index')->with('success', $data['status'] === 'published' ? 'Produk unggulan berhasil ditampilkan.' : 'Draf produk unggulan berhasil disimpan.');
    }

    public function edit(FeaturedProduct $featuredProduct)
    {
        return view('admin.featured-products.form', ['product' => $featuredProduct]);
    }

    public function update(FeaturedProductRequest $request, FeaturedProduct $featuredProduct)
    {
        $previousPhoto = $featuredProduct->foto;
        $data = $this->payload($request, $featuredProduct);
        $data['foto'] = $request->boolean('hapus_foto') ? null : $previousPhoto;
        if ($request->hasFile('foto')) {
            $data['foto'] = $this->images->store($request->file('foto'), 'featured-products');
        }
        $featuredProduct->update($data);
        if ($previousPhoto && $previousPhoto !== $data['foto']) {
            $this->images->delete($previousPhoto);
        }

        return redirect()->route('admin.featured-products.index')->with('success', $data['status'] === 'published' ? 'Produk unggulan berhasil diperbarui dan ditampilkan.' : 'Draf produk unggulan berhasil disimpan.');
    }

    public function destroy(FeaturedProduct $featuredProduct)
    {
        $photo = $featuredProduct->foto;
        $featuredProduct->delete();
        $this->images->delete($photo);

        return redirect()->route('admin.featured-products.index')->with('success', 'Produk unggulan berhasil dihapus.');
    }

    private function payload(FeaturedProductRequest $request, ?FeaturedProduct $product = null): array
    {
        $data = $request->safe()->only(['judul', 'caption']);
        $data['isi'] = Html::clean($request->validated('isi'));
        $data['urutan'] = $request->integer('urutan');
        $data['status'] = $request->validated('action') === 'publish' ? 'published' : 'draft';
        $data['published_at'] = $product?->published_at ?? ($data['status'] === 'published' ? now() : null);

        return $data;
    }
}
