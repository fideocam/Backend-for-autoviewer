/**
 * Resolve URLs to the PHP backend (sibling of /viewer/).
 * For local dev against Vite, set VITE_API_BASE (e.g. http://127.0.0.1:8080).
 */
export function backendUrl(path: string): string {
  const env = import.meta.env.VITE_API_BASE as string | undefined;
  const clean = path.replace(/^\//, '');
  if (env && env.length > 0) {
    return `${env.replace(/\/$/, '')}/${clean}`;
  }
  const baseDir = new URL('.', window.location.href);
  return new URL(`../${clean}`, baseDir).href;
}
