<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Page;
use App\Models\User;
use App\Models\BookmarkLink;
use Illuminate\Support\Facades\File;
use Helper;

class SitemapController extends Controller
{
    public function generatePropertySitemap()
    {
        // Retrieve total count of properties
        $totalCount = Property::whereNotNull('slug')->count();

        // Determine number of sub-sitemaps needed
        $numSubSitemaps = ceil($totalCount / 30000);

        // Generate property sub-sitemaps
        for ($i = 1; $i <= $numSubSitemaps; $i++) {
            $offset = ($i - 1) * 30000;
            $properties = Property::whereNotNull('slug')->skip($offset)->take(30000)->get();
            $xml = $this->generatePropertySubSitemap($properties);
            $path = 'public/sitemaps/property/property-sitemap' . $i . '.xml';
            file_put_contents($path, $xml);
        }

        // Generate parent sitemap index
        $sitemapIndex = '<?xml version="1.0" encoding="UTF-8"?>
                        <sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        for ($i = 1; $i <= $numSubSitemaps; $i++) {
            $sitemapIndex .= '<sitemap>
                                <loc>' . url('sitemaps/property/property-sitemap' . $i . '.xml') . '</loc>
                                <lastmod>' . now()->toDateString() . '</lastmod>
                            </sitemap>';
        }
        $sitemapIndex .= '</sitemapindex>';
        file_put_contents('public/sitemaps/property-sitemap.xml', $sitemapIndex);
        return "Property Sitemap Generated";
    }

    private function generatePropertySubSitemap($properties)
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>
                <urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($properties as $property) {
            $url = route('propertyDetails', $property->slug);
            $xml .= '<url>
                        <loc>' . $url . '</loc>
                        <lastmod>' . now()->toDateString() . '</lastmod>
                    </url>';
        }
        $xml .= '</urlset>';
        return $xml;
    }


    public function generatePageSitemap()
    {
        // Open XML sitemap
        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        $pages = Page::all();

        foreach ($pages as $page) {
            $url = route('page', $page->slug);
            $xml .= '<url><loc>' . $url . '</loc><lastmod>' . now()->toDateString() . '</lastmod></url>';
        }

        // Close XML sitemap
        $xml .= '</urlset>';

        // Output the sitemap
        $path = 'public/sitemaps/page-sitemap.xml';
        file_put_contents($path, $xml);
        return "Page Sitemap Generated";
    }

    public function generateUserSitemap()
    {
        // Open XML sitemap
        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        $users = User::whereNotNull('slug')->where('role_id', '>', 1)->get();
        foreach ($users as $user) {
            $url = route('public_profile', $user->slug);
            $xml .= '<url><loc>' . $url . '</loc><lastmod>' . now()->toDateString() . '</lastmod></url>';
        }
        // Close XML sitemap
        $xml .= '</urlset>';
        // Output the sitemap
        $path = 'public/sitemaps/user-sitemap.xml';
        file_put_contents($path, $xml);
        return "User Sitemap Generated";
    }

    public function generateBookMarkSitemap()
    {
        $totalCount = BookmarkLink::count();
        $numSubSitemaps = ceil($totalCount / 30000);
        for ($i = 1; $i <= $numSubSitemaps; $i++) {
            $offset = ($i - 1) * 30000;
            $bookmarks = BookmarkLink::skip($offset)->take(30000)->get();
            $xml = $this->generateBookMarkSubSitemap($bookmarks);
            $path = 'public/sitemaps/bookmark/bookmark-sitemap' . $i . '.xml';
            file_put_contents($path, $xml);
        }

        // Generate parent sitemap index
        $sitemapIndex = '<?xml version="1.0" encoding="UTF-8"?>
                        <sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        for ($i = 1; $i <= $numSubSitemaps; $i++) {
            $sitemapIndex .= '<sitemap>
                                <loc>' . url('sitemaps/bookmark/bookmark-sitemap' . $i . '.xml') . '</loc>
                                <lastmod>' . now()->toDateString() . '</lastmod>
                            </sitemap>';
        }
        $sitemapIndex .= '</sitemapindex>';
        file_put_contents('public/sitemaps/bookmark-sitemap.xml', $sitemapIndex);
        return "BookMark Sitemap Generated";
    }

    private function generateBookMarkSubSitemap($bookmarks)
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>
                <urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($bookmarks as $bookmark) {
            $url =  $bookmark->link;
            $xml .= '<url>
                        <loc>' . $url . '</loc>
                        <lastmod>' . now()->toDateString() . '</lastmod>
                    </url>';
        }
        $xml .= '</urlset>';
        return $xml;
    }
}
