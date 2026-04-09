{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}
@php
/**
 * @var \Illuminate\Database\Eloquent\Collection|\App\Models\Realisation[] $realisations
 * @var \Illuminate\Database\Eloquent\Collection|\App\Models\Offre[] $offres
 */
@endphp
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ url('/') }}</loc>
        <lastmod>{{ now()->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>{{ url('/qui-sommes-nous') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ url('/nos-services') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ url('/nos-realisations') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ url('/offres-d-emploi') }}</loc>
        <changefreq>daily</changefreq>
        <priority>0.8</priority>
    </url>

    @if (!empty($realisations))
        @foreach ($realisations as $realisation)
            <url>
                <loc>{{ url('/nos-realisations/' . $realisation->id) }}</loc>
                <lastmod>{{ $realisation->updated_at->tz('UTC')->toAtomString() }}</lastmod>
                <changefreq>monthly</changefreq>
                <priority>0.7</priority>
            </url>
        @endforeach
    @endif

    @if (!empty($offres))
        @foreach ($offres as $offre)
            <url>
                <loc>{{ url('/offres-d-emploi/' . $offre->id) }}</loc>
                <lastmod>{{ $offre->updated_at->tz('UTC')->toAtomString() }}</lastmod>
                <changefreq>weekly</changefreq>
                <priority>0.7</priority>
            </url>
        @endforeach
    @endif
</urlset>
