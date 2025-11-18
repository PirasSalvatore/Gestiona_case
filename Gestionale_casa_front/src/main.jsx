import { createRoot } from 'react-dom/client'
import { Provider, useDispatch } from 'react-redux'
import { store } from './store/store'
import { fetchCurrentUser } from './features/authSlice'
import { useEffect, useState } from 'react';
import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap/dist/js/bootstrap.bundle.min.js'
import '@fontsource/material-symbols-outlined/400.css'
import App from './App.jsx'

function AuthInizializer({ children }) {
  const dispatch = useDispatch()
  const [ready, setReady] = useState(false)

  useEffect(() => {
    dispatch(fetchCurrentUser())
      .finally(() => setReady(true))
  }, [dispatch])

  if (!ready) return <div>Loading...</div>
  return children
}

createRoot(document.getElementById('root')).render(
  <Provider store={store}>
    <AuthInizializer>
      <App />
    </AuthInizializer>
  </Provider>
)
