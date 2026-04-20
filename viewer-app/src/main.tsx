import React from 'react';
import ReactDOM from 'react-dom/client';
import { createHashRouter, RouterProvider } from 'react-router-dom';
import 'bootstrap/dist/css/bootstrap.min.css';
import './styles.css';
import { GalleryListPage } from './pages/GalleryListPage';
import { GalleryViewerPage } from './pages/GalleryViewerPage';

const router = createHashRouter([
  { path: '/', element: <GalleryListPage /> },
  { path: '/gallery/:id', element: <GalleryViewerPage /> },
]);

ReactDOM.createRoot(document.getElementById('root')!).render(
  <React.StrictMode>
    <RouterProvider router={router} />
  </React.StrictMode>,
);
