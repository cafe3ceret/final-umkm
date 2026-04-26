<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'nullable|string|max:100',
            'description' => 'required|string',
            'owner'       => 'nullable|string|max:255',
            'address'     => 'nullable|string',
            'whatsapp'    => 'nullable|string|max:20',
            'phone'       => 'nullable|string|max:20',
            'map'         => 'nullable|string',
            'image'       => 'nullable|image|max:4096',
            'gallery.*'   => 'nullable|image|max:4096',
        ]);

        $data = $request->only(['name', 'category', 'description', 'owner', 'address', 'whatsapp', 'phone', 'map']);

        // Normalise the map URL before saving
        if (!empty($data['map'])) {
            $data['map'] = $this->resolveMapUrl($data['map']);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Handle gallery (multiple images)
        if ($request->hasFile('gallery')) {
            $galleryPaths = [];
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('products/gallery', 'public');
            }
            $data['gallery'] = $galleryPaths;
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'nullable|string|max:100',
            'description' => 'required|string',
            'owner'       => 'nullable|string|max:255',
            'address'     => 'nullable|string',
            'whatsapp'    => 'nullable|string|max:20',
            'phone'       => 'nullable|string|max:20',
            'map'         => 'nullable|string',
            'image'       => 'nullable|image|max:4096',
            'gallery.*'   => 'nullable|image|max:4096',
        ]);

        $data = $request->only(['name', 'category', 'description', 'owner', 'address', 'whatsapp', 'phone', 'map']);

        // Normalise the map URL before saving
        if (!empty($data['map'])) {
            $data['map'] = $this->resolveMapUrl($data['map']);
        }

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Handle gallery replacement
        if ($request->hasFile('gallery')) {
            // Delete old gallery images
            if ($product->gallery) {
                foreach ($product->gallery as $oldPath) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            $galleryPaths = [];
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('products/gallery', 'public');
            }
            $data['gallery'] = $galleryPaths;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        if ($product->gallery) {
            foreach ($product->gallery as $path) {
                Storage::disk('public')->delete($path);
            }
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Normalise any Google Maps URL / iframe snippet into a valid embed URL.
     *
     * Handles:
     *  • https://maps.app.goo.gl/...   – short link, follows redirect
     *  • https://goo.gl/maps/...       – old short link, follows redirect
     *  • Full <iframe src="..."> tag pasted by the user
     *  • Regular Google Maps URLs (extracts coordinates or q= param)
     *  • Already-valid embed URLs (returned as-is)
     */
    private function resolveMapUrl(string $raw): string
    {
        $url = trim($raw);

        // 1. Extract src from a pasted <iframe> tag
        if (str_contains($url, '<iframe')) {
            preg_match('/src=["\']([^"\']+)["\']/', $url, $m);
            $url = trim($m[1] ?? '');
        }

        if ($url === '') {
            return $raw;
        }

        // 2. Resolve short links (maps.app.goo.gl / goo.gl/maps)
        if (
            str_contains($url, 'maps.app.goo.gl') ||
            str_contains($url, 'goo.gl/maps')
        ) {
            $resolved = $this->followRedirect($url);
            if ($resolved && $resolved !== $url) {
                $url = $resolved;
            }
        }

        // 3. Already a valid embed URL – return as-is
        if (str_contains($url, 'google.com/maps/embed')) {
            return $url;
        }

        // 4. Regular Google Maps URL – convert to embed
        if (str_contains($url, 'google.com/maps') || str_contains($url, 'maps.google.com')) {

            // 4a. Coordinates in path  (@lat,lng,zoom)
            if (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $coords)) {
                $lat = $coords[1];
                $lng = $coords[2];
                return "https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d2000"
                     . "!2d{$lng}!3d{$lat}"
                     . "!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0"
                     . "!3m2!1sid!2sid!4v1";
            }

            // 4b. ?q= / &q= query param
            if (preg_match('/[?&]q=([^&]+)/', $url, $q)) {
                $clean = preg_replace('/&output=[^&]*/', '', $url);
                $sep   = str_contains($clean, '?') ? '&' : '?';
                return $clean . $sep . 'output=embed';
            }

            // 4c. Generic fallback – append output=embed
            $sep = str_contains($url, '?') ? '&' : '?';
            return $url . $sep . 'output=embed';
        }

        // 5. Unknown format – store as-is
        return $url;
    }

    /**
     * Follow HTTP redirects manually (HEAD request) and return the final URL.
     * Returns null when the URL does not redirect or on network failure.
     */
    private function followRedirect(string $url, int $maxRedirects = 10): ?string
    {
        $current       = $url;
        $redirectsLeft = $maxRedirects;

        while ($redirectsLeft-- > 0) {
            $ctx = stream_context_create([
                'http' => [
                    'method'          => 'HEAD',
                    'follow_location' => 0,   // follow manually so we can capture the URL
                    'timeout'         => 5,
                    'ignore_errors'   => true,
                ],
                'ssl'  => [
                    'verify_peer'      => false,
                    'verify_peer_name' => false,
                ],
            ]);

            @file_get_contents($current, false, $ctx);

            if (empty($http_response_header)) {
                break;
            }

            // Find the last Location header in the response
            $location = null;
            foreach ($http_response_header as $header) {
                if (preg_match('/^Location:\s*(.+)/i', $header, $lm)) {
                    $location = trim($lm[1]);
                }
            }

            if (!$location) {
                break; // no more redirects
            }

            // Handle relative redirects
            if (!str_starts_with($location, 'http')) {
                $parts    = parse_url($current);
                $location = ($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? '') . $location;
            }

            $current = $location;

            // Stop as soon as we land on a Google Maps page
            if (str_contains($current, 'google.com/maps')) {
                break;
            }
        }

        return $current !== $url ? $current : null;
    }
}
