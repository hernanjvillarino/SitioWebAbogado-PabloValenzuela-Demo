{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
  <url>
    <loc>{{ url('/').'/' }}</loc>
    <lastmod>{{ date('Y-m-d', filemtime(resource_path('views/home.blade.php'))) }}</lastmod>
    <changefreq>monthly</changefreq>
    <priority>1.0</priority>
    <image:image><image:loc>{{ asset('assets/img/foto.jpg') }}</image:loc></image:image>
    <image:image><image:loc>{{ asset('assets/img/abogado.jpg') }}</image:loc></image:image>
  </url>
</urlset>
