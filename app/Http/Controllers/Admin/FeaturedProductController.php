<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FeaturedProductRequest;
use App\Models\FeaturedProduct;
use App\Services\ImageService;
use App\Support\Html;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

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
        $product = $this->saveProduct($request, new FeaturedProduct);

        return redirect()->route('admin.featured-products.index')->with('success', $product->status === 'published' ? 'Produk unggulan berhasil ditampilkan.' : 'Draf produk unggulan berhasil disimpan.');
    }

    public function edit(FeaturedProduct $featuredProduct)
    {
        return view('admin.featured-products.form', ['product' => $featuredProduct]);
    }

    public function update(FeaturedProductRequest $request, FeaturedProduct $featuredProduct)
    {
        $this->saveProduct($request, $featuredProduct);

        return redirect()->route('admin.featured-products.index')->with('success', $featuredProduct->status === 'published' ? 'Produk unggulan berhasil diperbarui dan ditampilkan.' : 'Draf produk unggulan berhasil disimpan.');
    }

    public function destroy(FeaturedProduct $featuredProduct)
    {
        $photos = $featuredProduct->photoPaths();
        $featuredProduct->delete();
        foreach ($photos as $photo) {
            $this->images->delete($photo);
        }

        return redirect()->route('admin.featured-products.index')->with('success', 'Produk unggulan berhasil dihapus.');
    }

    private function saveProduct(FeaturedProductRequest $request, FeaturedProduct $product): FeaturedProduct
    {
        $previousPhotos = $product->photoPaths();
        $removed = $request->validated('hapus_fotos') ?? [];
        if ($request->boolean('hapus_foto') || $request->hasFile('foto')) {
            $removed[] = $product->foto;
        }
        $cover = in_array($product->foto, $removed, true) ? null : $product->foto;
        $photos = array_values(array_diff($previousPhotos, $removed, [$product->foto]));
        $captions = $product->foto_captions ?? [];
        $titles = $product->foto_titles ?? [];
        $uploaded = [];

        try {
            if ($request->hasFile('foto')) {
                $uploaded[] = $cover = $this->images->store($request->file('foto'), 'featured-products');
            }
            foreach ($request->file('fotos', []) as $file) {
                $uploaded[] = $photos[] = $this->images->store($file, 'featured-products');
            }
            foreach ($request->validated('kegiatan') ?? [] as $activity) {
                $path = $activity['path'] ?? null;
                $title = array_key_exists('judul', $activity) ? ($activity['judul'] ?? '') : ($titles[$path ?? ''] ?? '');
                if ($path && in_array($path, $removed, true)) {
                    continue;
                }
                if (isset($activity['foto'])) {
                    $uploaded[] = $newPath = $this->images->store($activity['foto'], 'featured-products');
                    if ($path) {
                        $photos[array_search($path, $photos, true)] = $newPath;
                    } else {
                        $photos[] = $newPath;
                    }
                    $path = $newPath;
                }
                $captions[$path] = $activity['caption'] ?? '';
                $titles[$path] = $title;
            }
            if (! $cover && ($product->foto || $request->hasFile('fotos'))) {
                $cover = array_shift($photos);
            }
            $data = $this->payload($request, $product);
            $data['foto'] = $cover;
            $data['fotos'] = $photos;
            $data['foto_captions'] = array_intersect_key($captions, array_flip($photos));
            $data['foto_titles'] = array_intersect_key($titles, array_flip($photos));
            DB::transaction(fn () => $product->fill($data)->save());
        } catch (Throwable $exception) {
            foreach ($uploaded as $photo) {
                $this->images->delete($photo);
            }
            throw $exception;
        }

        foreach (array_diff($previousPhotos, $product->photoPaths()) as $photo) {
            $this->images->delete($photo);
        }

        return $product;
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
