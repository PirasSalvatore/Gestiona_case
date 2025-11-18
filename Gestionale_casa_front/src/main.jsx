import App from './App.jsx'
import { createRoot } from 'react-dom/client'
import { AuthProvider } from "./context/AuthContext";
import { HouseProvider } from './context/HouseContex.jsx';
import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap/dist/js/bootstrap.bundle.min.js'
import '@fontsource/material-symbols-outlined/400.css'
import { Provider } from 'react-redux'
import { store } from './store/store.js'

createRoot(document.getElementById('root')).render(
  <Provider store={store}>
    <HouseProvider>
      <AuthProvider>
        <App />
      </AuthProvider>
    </HouseProvider>
  </Provider>
)
