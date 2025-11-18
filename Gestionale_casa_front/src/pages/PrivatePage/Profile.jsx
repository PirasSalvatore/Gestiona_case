import { useNavigate } from 'react-router-dom';
import { useSelector, useDispatch } from 'react-redux';
import { logoutUser } from '../../features/authSlice.js';

export default function Profile() {

    const user = useSelector((state) => state.auth.current)
    const dispatch = useDispatch();
    const navigate = useNavigate();

    const logout = () => {
        dispatch(logoutUser())
            .finally(() => {
                navigate('/', { replace: true });
            });
    };

    if (!user) return <p>Nessun utente autenticato.</p>

    return (
        <div>
            <h2>Profilo</h2>
            <p><strong>Nome:</strong> {user.name}</p>
            <p><strong>Email:</strong> {user.email}</p>

            <button onClick={logout}>Logout</button>
        </div>
    );
}
