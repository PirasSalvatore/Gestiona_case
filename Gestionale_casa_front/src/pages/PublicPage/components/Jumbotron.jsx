import { Link } from "react-router-dom";

export default function Jumbotron() {
    return (
        <div className="jumbotron">
            <div className="container">
                <div className="row align-items-center g-5 py-5">
                    <div className="col-lg-6">
                        <h1 className="display-4 fw-bold lh-1 mb-3">Gestione semplice della casa e degli inquilini</h1>
                        <p className="lead">Organizza tutto, dall'affitto e le utenze ai programmi di pulizia, in un unico
                            posto. Semplifica la tua esperienza di vita condivisa.</p>
                        <div className="d-grid gap-2 d-md-flex justify-content-md-start">
                            <Link to="/Register" className="btn btn-primary btn-lg px-4 me-md-2">Inizia ora</Link>
                            <Link to="/About" className="btn btn-outline-secondary btn-lg px-4">Scopri di più</Link>
                        </div>
                    </div>
                    <div className="col-lg-6">
                        <img alt="An abstract, warm illustration of a community of houses and people, symbolizing organization and home management."
                            className="img-fluid hero-img"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDzrAZIHODzObPzPsE2fnm6JdBoyywfXDEon62cS7XDksYcj18SmXC9atP-gmIUMIN3PlBPITqcIu7WCPzqWIQcKBLcNWSZ_AIxFWpleMDwNGVB4cEtXda6G6UfTgG_GnP9jDtj0pNqorEeTUNyR8JQ50wb1YBr9pVZAArS5ZD3mGnzlW7VLqUmb1ySay7wjvgulpa0mkPGSY2E-q0CLekBUTxVlly5vUddl1sRUbetZv4SPACc3U82rQ2Yrc9o1admeqV-cveZZ4qz" />
                    </div>
                </div>
            </div>
        </div>
    );
}