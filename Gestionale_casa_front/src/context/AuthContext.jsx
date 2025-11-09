import { createContext, useContext, useState, useEffect } from "react";
import axiosClient from "../api/axiosClient";

const AuthContext = createContext();

export function AuthProvider({ children }) {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(true);

    // Recupera l'utente autenticato al mount
    useEffect(() => {
        axiosClient.get("/api/me")
            .then(res => setUser(res.data))
            .catch(() => setUser(null))
            .finally(() => setLoading(false));
    }, []);

    const login = async (email, password) => {
        await axiosClient.get("/sanctum/csrf-cookie");
        const res = await axiosClient.post("/api/auth/login", { email, password });
        setUser(res.data.user);
    };

    const logout = async () => {
        await axiosClient.post("/api/auth/logout");
        setUser(null);
    };

    const register = async (name, email, password, password_confirmation) => {
        await axiosClient.get("/sanctum/csrf-cookie");
        const res = await axiosClient.post("/api/auth/register", { name, email, password, password_confirmation });
        setUser(res.data.user);
    };

    return (
        <AuthContext.Provider value={{ user, loading, login, logout, register }}>
            {children}
        </AuthContext.Provider>
    );
}

export const useAuth = () => useContext(AuthContext);