import 'isomorphic-fetch';
import * as sitemapUtils from '../../../src/server/sitemaps/sitemapUtils';
describe('createSitemapIndex()', () => {
	it('returns a sitemap index with no sitemaps', async () => {
		const sitemaps: sitemapUtils.SitemapSchemaSitemapElement[] = [];
		const res = sitemapUtils.createSitemapIndex(sitemaps);

		const xml = await res.text();

		expect(res.headers.get('Content-Type')).toBe('application/xml');
		expect(xml).toMatchSnapshot();
	});

	it('returns a sitemap index with specified sitemaps', async () => {
		const sitemaps: sitemapUtils.SitemapSchemaSitemapElement[] = [
			{
				loc: 'http://localhost:3000/post-sitemap.xml',
				lastmod: '2022-01-01',
			},
			{
				loc: 'http://localhost:3000/page-sitemap.xml',
			},
		];

		const res = sitemapUtils.createSitemapIndex(sitemaps);

		const xml = await res.text();

		expect(res.headers.get('Content-Type')).toBe('application/xml');
		expect(xml).toMatchSnapshot();
	});
});

describe('createSitemap()', () => {
	it('returns a sitemap with no links', async () => {
		const urls: sitemapUtils.SitemapSchemaUrlElement[] = [];
		const res = sitemapUtils.createSitemap(urls);

		const xml = await res.text();

		expect(res.headers.get('Content-Type')).toBe('application/xml');
		expect(xml).toMatchSnapshot();
	});

	it('returns a sitemap with specified urls', async () => {
		const urls: sitemapUtils.SitemapSchemaUrlElement[] = [
			{
				loc: 'http://localhost:3000/',
				lastmod: '2022-01-01',
				changefreq: 'daily',
				priority: 0.9,
			},
			{
				loc: 'http://localhost:3000/about',
				lastmod: '2022-01-01',
			},
			{
				loc: 'http://localhost:3000/contact',
				priority: 0.4,
			},
			{
				loc: 'http://localhost:3000/team',
				changefreq: 'monthly',
			},
			{
				loc: 'http://localhost:3000/blog',
			},
		];
		const res = sitemapUtils.createSitemap(urls);

		const xml = await res.text();

		expect(res.headers.get('Content-Type')).toBe('application/xml');
		expect(xml).toMatchSnapshot();
	});
});

describe('XML escaping', () => {
	const markup = `</loc><b a="1" c='2'>&]]>`;
	const escaped =
		'&lt;/loc&gt;&lt;b a=&quot;1&quot; c=&apos;2&apos;&gt;&amp;]]&gt;';

	it('escapes every value of a sitemap index', async () => {
		const xml = await sitemapUtils
			.createSitemapIndex([{ loc: markup, lastmod: markup }])
			.text();

		expect(xml).toContain(`<loc>${escaped}</loc>`);
		expect(xml).toContain(`<lastmod>${escaped}</lastmod>`);
	});

	it('escapes every value of a sitemap', async () => {
		const xml = await sitemapUtils
			.createSitemap([
				{
					loc: markup,
					lastmod: markup,
					changefreq: markup,
					priority: markup,
				} as unknown as sitemapUtils.SitemapSchemaUrlElement,
			])
			.text();

		['loc', 'lastmod', 'changefreq', 'priority'].forEach((tag) => {
			expect(xml).toContain(`<${tag}>${escaped}</${tag}>`);
		});
	});

	it.each([
		['http://localhost/?a=1&b=2', 'http://localhost/?a=1&amp;b=2'],
		['http://localhost/?a=1&amp;b=2', 'http://localhost/?a=1&amp;b=2'],
		['http://localhost/?a=1&#038;b=2', 'http://localhost/?a=1&#038;b=2'],
		['http://localhost/?a=1&copy=2', 'http://localhost/?a=1&amp;copy=2'],
	])('writes %s with each ampersand escaped once', async (loc, expected) => {
		const xml = await sitemapUtils.createSitemap([{ loc }]).text();

		expect(xml).toContain(`<loc>${expected}</loc>`);
	});
});
