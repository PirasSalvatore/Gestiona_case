import { useAuth } from "../../context/AuthContext";

export default function Profile() {
    const { user, logout } = useAuth();

    if (!user) return <p>Nessun utente autenticato.</p>;

    return (
        <div>
            <h2>Profilo</h2>
            <p><strong>Nome:</strong> {user.name}</p>
            <p><strong>Email:</strong> {user.email}</p>

            <button onClick={logout}>Logout</button>
        </div>
    );
}
