import { BrowserRouter } from 'react-router-dom';
import AppRoutes from './routes/AppRoutes';

export default function App() {

  /* console.log('User in App.jsx:', user); */

  return (
    <BrowserRouter>
      <AppRoutes />
    </BrowserRouter>
  );
}
