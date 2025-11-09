import { Link } from 'react-router-dom';

export default function Footer() {
    return (
        <div className="container">
            <footer className="d-flex flex-wrap justify-content-between align-items-center py-3 my-4 border-top">
                <p className="col-md-4 mb-0 text-muted">© 2024 Gesanal. All rights reserved.</p>

                <ul className="nav col-md-4 justify-content-end">
                    <li className="nav-item"><Link className="nav-link px-2 text-muted" to="#">About</Link></li>
                    <li className="nav-item"><Link className="nav-link px-2 text-muted" to="#">Contact</Link></li>
                    <li className="nav-item"><Link className="nav-link px-2 text-muted" to="#">Terms</Link></li>
                    <li className="nav-item"><Link className="nav-link px-2 text-muted" to="#">Privacy</Link></li>
                </ul>
            </footer>
        </div>
    );
}