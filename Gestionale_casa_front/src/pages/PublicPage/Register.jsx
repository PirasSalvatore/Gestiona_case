import { Header, Footer } from './components';
import { useState } from "react";
import { useAuth } from "../../context/AuthContext";
import { useNavigate } from 'react-router-dom';


export default function Register() {
    const navigate = useNavigate();
    const { register } = useAuth();
    const [name, setName] = useState("");
    const [email, setEmail] = useState("");
    const [password, setPassword] = useState("");
    const [confirmPassword, setConfirmPassword] = useState("");
    const [error, setError] = useState("");

    const handleSubmit = async e => {
        e.preventDefault();
        try {
            await register(name, email, password, confirmPassword);
            navigate('/profile', { replace: true });
        } catch (err) {
            setError(err.response?.data?.message || "Credenziali non valide.");
        }
    };

    return (
        <>
            <Header />

            <main>

                <div className="container mt-5">
                    <h2>Registrati</h2>
                    <form onSubmit={handleSubmit} className='row'>
                        <div className="col-6 mb-3">
                            <label htmlFor="Name" className="form-label">Name</label>
                            <input type="Name" className="form-control" id="Name"
                                onChange={e => setName(e.target.value)} required />
                        </div>
                        <div className="col-6 mb-3">
                            <label htmlFor="email" className="form-label">Email</label>
                            <input type="email" className="form-control" id="email"
                                onChange={e => setEmail(e.target.value)} required />
                        </div>
                        <div className="col-6 mb-3">
                            <label htmlFor="password" className="form-label">Password</label>
                            <input type="password" className="form-control" id="password"
                                onChange={e => setPassword(e.target.value)} required />
                        </div>
                        <div className="col-6 mb-3">
                            <label htmlFor="confirmPassword" className="form-label">Conferma Password</label>
                            <input type="password" className="form-control" id="confirmPassword"
                                onChange={e => setConfirmPassword(e.target.value)} required />
                        </div>
                        <div className="col-12 text-center">
                            <button type="submit" className="btn btn-primary">Registrati</button>
                        </div>
                    </form>

                    {error &&
                        <div className="alert alert-danger mt-3" role="alert">
                            {error}
                        </div>
                    }
                </div>

            </main>

            <Footer />

        </>
    );
}