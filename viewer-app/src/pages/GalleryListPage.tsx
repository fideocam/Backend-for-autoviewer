import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { backendUrl } from '../config';

export type GalleryRow = { id: number; link: string; nimi: string };

export function GalleryListPage() {
  const [rows, setRows] = useState<GalleryRow[] | null>(null);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    let cancelled = false;
    (async () => {
      try {
        const res = await fetch(backendUrl('api/galleries.php'));
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const data = (await res.json()) as GalleryRow[];
        if (!cancelled) setRows(Array.isArray(data) ? data : []);
      } catch (e) {
        if (!cancelled) setError(e instanceof Error ? e.message : 'Failed to load galleries');
      }
    })();
    return () => {
      cancelled = true;
    };
  }, []);

  return (
    <div className="d-flex flex-column min-vh-100">
      <nav className="navbar navbar-dark bg-dark shadow-sm">
        <div className="container">
          <span className="navbar-brand mb-0 h1">Galleries</span>
          <a className="link-light small" href="../admin/index.php">
            Admin
          </a>
        </div>
      </nav>

      <main className="container py-4 flex-grow-1">
        {error && <div className="alert alert-danger">{error}</div>}
        {rows === null && !error && <p className="text-muted">Loading…</p>}
        {rows && rows.length === 0 && <p className="text-muted">No galleries yet.</p>}
        {rows && rows.length > 0 && (
          <div className="list-group">
            {rows.map((g) => (
              <Link
                key={g.id}
                className="list-group-item list-group-item-action"
                to={`/gallery/${g.id}`}
              >
                <div className="fw-semibold">{g.link || `Gallery #${g.id}`}</div>
                {g.nimi ? <div className="small text-muted">{g.nimi}</div> : null}
              </Link>
            ))}
          </div>
        )}
      </main>
    </div>
  );
}
