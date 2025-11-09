import { BrowserRouter } from 'react-router-dom';
import { useAuth } from "./context/AuthContext";
import AppRoutes from './routes/AppRoutes';

export default function App() {

  const { user, loading } = useAuth()

  if (loading) {
    return (
      <div className="d-flex min-vh-100 align-items-center justify-content-center">
        <div className="spinner-border text-primary" role="status" aria-label="Caricamento..." />
      </div>
    )
  }

  /* console.log('User in App.jsx:', user); */

  return (
    <BrowserRouter>
      <AppRoutes isAuthenticated={Boolean(user)} />
    </BrowserRouter>
  );
}
