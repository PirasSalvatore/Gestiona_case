import { useDispatch, useSelector } from 'react-redux'
import { loginUser } from '../../features/authSlice'

import { Header, Footer } from "./components";
import { Link, useNavigate } from "react-router-dom";

export default function Login() {
    const navigate = useNavigate();

    const dispatch = useDispatch();
    const { current: user, status, error } = useSelector((state) => state.auth);
    const showError = Boolean(error?.message && error.message !== 'Unauthenticated.');



    const handleSubmit = async e => {
        e.preventDefault();

        const form = e.currentTarget
        const formData = new FormData(form)
        const email = formData.get('email')
        const password = formData.get('password')

        try {
            await dispatch(loginUser({ email, password })).unwrap()
            navigate('/dashboard', { replace: true })
        } catch { }
    };

    //console.log('Auth status:', status, 'Error:', error);

    return (
        <>
            <Header />

            <div className="d-flex min-vh-100 align-items-center justify-content-center py-4">
                <div className="container">
                    <div className="row justify-content-center">
                        <div className="col-12 col-md-8 col-lg-5 text-center mb-4">
                            <div className="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-25 p-3 mb-3">
                                <span className="material-symbols-outlined text-primary fs-2">Gesanal</span>
                            </div>
                            <h1 className="fw-bold text-dark">Gesionale della tua casa</h1>
                        </div>

                        <div className="col-12 col-md-8 col-lg-5">
                            <div className="card shadow-sm border-0">
                                <div className="card-body p-4 p-sm-5">
                                    <div className="mb-4 text-center">
                                        <p className="h3 fw-bold mb-2 text-dark">Accedi al tuo account</p>
                                        <p className="text-muted mb-0">Inserisci le tue credenziali per accedere alla tua dashboard.</p>
                                    </div>

                                    <form className="d-flex flex-column gap-4" onSubmit={handleSubmit}>
                                        <div className="text-start">
                                            <label htmlFor="email" className="form-label fw-semibold">Email</label>
                                            <input
                                                id="email"
                                                type="email"
                                                className="form-control form-control-lg"
                                                placeholder="Inserisci la tua email"
                                                name="email"
                                            />
                                        </div>

                                        <div className="text-start">
                                            <label htmlFor="password" className="form-label fw-semibold">Password</label>
                                            <input
                                                id="password"
                                                type="password"
                                                className="form-control form-control-lg"
                                                placeholder="Inserisci la tua password"
                                                name="password"
                                            />
                                        </div>

                                        <div className="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                                            <div className="form-check">
                                                <input className="form-check-input" type="checkbox" id="remember-me" />
                                                <label className="form-check-label" htmlFor="remember-me">Ricordami</label>
                                            </div>
                                            <a className="text-decoration-none fw-semibold text-primary" href="#">password dimenticata?</a>
                                        </div>

                                        <div>
                                            <button type="submit" className="btn btn-primary btn-lg w-100">Accedi</button>
                                        </div>
                                        {showError &&
                                            <div className="alert alert-danger mt-3" role="alert">
                                                {error.message}
                                            </div>
                                        }
                                    </form>

                                    <p className="text-center text-muted mt-4 mb-0">
                                        Non hai un account?
                                        <Link className="fw-semibold text-primary text-decoration-none" to="/register">Registrati</Link>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <Footer />
        </>
    );
}
