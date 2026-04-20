import type { CSSProperties } from 'react';
import { useEffect, useMemo, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import { Autoplay, Keyboard, Navigation, Pagination } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/react';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import { backendUrl } from '../config';
import { parseGalleryXml, type GalleryMeta } from '../galleryXml';

export function GalleryViewerPage() {
  const { id } = useParams();
  const galleryId = useMemo(() => Number.parseInt(id ?? '', 10), [id]);
  const [meta, setMeta] = useState<GalleryMeta | null>(null);
  const [slides, setSlides] = useState<{ src: string; captionLines: string[] }[]>([]);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    if (!Number.isFinite(galleryId) || galleryId < 1) {
      setError('Invalid gallery id');
      return;
    }
    let cancelled = false;
    (async () => {
      try {
        const url = backendUrl(`gallerydata.php?id=${galleryId}`);
        const res = await fetch(url);
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const xml = await res.text();
        const parsed = parseGalleryXml(xml);
        if (cancelled) return;
        setMeta(parsed.meta);
        setSlides(parsed.slides);
        setError(null);
      } catch (e) {
        if (!cancelled) setError(e instanceof Error ? e.message : 'Failed to load gallery');
      }
    })();
    return () => {
      cancelled = true;
    };
  }, [galleryId]);

  const delayMs = Math.round((meta?.displayTimeSec ?? 3) * 1000);

  return (
    <div className="d-flex flex-column min-vh-100">
      <nav
        className="navbar navbar-dark shadow-sm"
        style={{ backgroundColor: meta?.frameColor ?? '#212529' }}
      >
        <div className="container-fluid d-flex align-items-center gap-2">
          <Link to="/" className="btn btn-sm btn-outline-light">
            ← Galleries
          </Link>
          <span className="navbar-text text-white text-truncate">{meta?.title ?? 'Gallery'}</span>
        </div>
      </nav>

      {error && (
        <div className="container py-3">
          <div className="alert alert-danger">{error}</div>
        </div>
      )}

      {!error && slides.length === 0 && meta && (
        <div className="container py-3">
          <p className="text-muted">This gallery has no images yet.</p>
        </div>
      )}

      {slides.length > 0 && (
        <Swiper
          className="viewer-swiper"
          modules={[Navigation, Pagination, Keyboard, Autoplay]}
          navigation
          pagination={{ clickable: true }}
          keyboard={{ enabled: true }}
          autoplay={{ delay: delayMs, disableOnInteraction: false, pauseOnMouseEnter: true }}
          loop={slides.length > 1}
          style={
            {
              '--swiper-navigation-color': '#fff',
              '--swiper-pagination-color': '#fff',
              padding: meta?.imagePadding ?? 0,
            } as CSSProperties
          }
        >
          {slides.map((s, idx) => (
            <SwiperSlide key={`${s.src}-${idx}`}>
              <img src={s.src} alt="" loading={idx === 0 ? 'eager' : 'lazy'} />
              {s.captionLines.length > 0 ? (
                <div className="viewer-caption">
                  {s.captionLines.map((line, li) => (
                    <span key={li}>
                      {li > 0 ? <br /> : null}
                      {line}
                    </span>
                  ))}
                </div>
              ) : null}
            </SwiperSlide>
          ))}
        </Swiper>
      )}
    </div>
  );
}
