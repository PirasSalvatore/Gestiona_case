import { createContext, useContext, useState, useEffect } from "react";
import axiosClient from "../api/axiosClient";

const AuthContext = createContext();

export function AuthProvider({ children }) {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(true);

    const reloadUser = async () => {
        setLoading(true);
        try {
            const res = await axiosClient.get("/api/me");
            setUser(res.data);
        } catch {
            setUser(null);
        } finally {
            setLoading(false);
        }
    };

    // Recupera l'utente autenticato al mount
    useEffect(() => {
        reloadUser();
    }, []);

    const login = async (email, password) => {
        await axiosClient.get("/sanctum/csrf-cookie");
        const res = await axiosClient.post("/api/auth/login", { email, password });
        setUser(res.data.user);
    };

    const logout = async () => {
        try {
            console.log('Invio logout…')
            const res = await axiosClient.post('/api/auth/logout')
            console.log('Risposta logout:', res.status, res.data)
            setUser(null)
        } catch (error) {
            console.error('Errore logout:', error.response ?? error)
        }
    };

    const register = async (name, email, password, password_confirmation) => {
        await axiosClient.get("/sanctum/csrf-cookie");
        const res = await axiosClient.post("/api/auth/register", { name, email, password, password_confirmation });
        setUser(res.data.user);
    };

    return (
        <AuthContext.Provider value={{ user, loading, login, logout, register, reloadUser }}>
            {children}
        </AuthContext.Provider>
    );
}

export const useAuth = () => useContext(AuthContext);