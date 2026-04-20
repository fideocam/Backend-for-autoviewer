import { backendUrl } from './config';

export type GalleryMeta = {
  title: string;
  frameColor: string;
  frameWidth: number;
  imagePadding: number;
  displayTimeSec: number;
};

export type GallerySlide = {
  src: string;
  captionLines: string[];
};

function numAttr(el: Element | null, name: string, fallback: number): number {
  if (!el) return fallback;
  const v = parseFloat(el.getAttribute(name) ?? '');
  return Number.isFinite(v) ? v : fallback;
}

function textContent(el: Element | null): string {
  return el?.textContent?.trim() ?? '';
}

export function parseGalleryXml(xmlText: string): { meta: GalleryMeta; slides: GallerySlide[] } {
  const doc = new DOMParser().parseFromString(xmlText, 'application/xml');
  const err = doc.querySelector('parsererror');
  if (err) {
    throw new Error('Invalid gallery XML');
  }
  const root = doc.querySelector('gallery');
  if (!root) {
    throw new Error('Missing <gallery> root');
  }

  const meta: GalleryMeta = {
    title: root.getAttribute('title') ?? '',
    frameColor: root.getAttribute('frameColor') ?? '#181818',
    frameWidth: numAttr(root, 'frameWidth', 0),
    imagePadding: numAttr(root, 'imagePadding', 0),
    displayTimeSec: Math.max(1, numAttr(root, 'displayTime', 3)),
  };

  const slides: GallerySlide[] = [];

  root.querySelectorAll('image').forEach((node) => {
    const fn = textContent(node.querySelector('filename'));
    const cap = textContent(node.querySelector('caption'));
    if (!fn) return;
    const rel = fn.replace(/^\//, '');
    const src = backendUrl(rel);
    const captionLines = cap
      .split('\n')
      .map((line) => line.trim())
      .filter(Boolean);
    slides.push({ src, captionLines });
  });

  return { meta, slides };
}
