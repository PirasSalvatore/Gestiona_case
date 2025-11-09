import App from './App.jsx'
import { createRoot } from 'react-dom/client'
import { AuthProvider } from "./context/AuthContext";
import { HouseProvider } from './context/HouseContex.jsx';
import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap/dist/js/bootstrap.bundle.min.js'
import '@fontsource/material-symbols-outlined/400.css'

createRoot(document.getElementById('root')).render(
  <HouseProvider>
    <AuthProvider>
      <App />
    </AuthProvider>
  </HouseProvider>
)
