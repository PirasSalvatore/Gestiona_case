import './HomePage.css';
import { Link } from 'react-router-dom';
import { Header, Jumbotron, Footer } from '../components';


export default function HomePage() {



    return (
        <>
            <Header />

            <main>
                <Jumbotron />

                <div className="container px-4 py-5">
                    <h2 className="pb-2 border-bottom text-center display-6 fw-bold">Tutto ciò che ti serve per gestire la tua casa</h2>
                    <p className="text-center text-muted mb-5">
                        La nostra piattaforma offre un'ampia gamma di strumenti per rendere la coabitazione e la gestione immobiliare senza soluzione di continuità e senza stress.
                    </p>
                    <div className="row g-4 py-5 row-cols-1 row-cols-lg-3">
                        <div className="col d-flex align-items-start">
                            <div className="me-3">
                                <span className="material-symbols-outlined feature-icon">receipt_long</span>
                            </div>
                            <div>
                                <h3 className="fs-4">Gestione delle spese condivise</h3>
                                <p>Dividi facilmente le bollette, tieni traccia delle spese comuni e gestisci i pagamenti con la massima trasparenza.</p>
                            </div>
                        </div>
                        <div className="col d-flex align-items-start">
                            <div className="me-3">
                                <span className="material-symbols-outlined feature-icon">group</span>
                            </div>
                            <div>
                                <h3 className="fs-4">Informazioni centralizzate sugli inquilini</h3>
                                <p>Tieni tutti i dettagli di contatto degli inquilini, i contratti di locazione e la cronologia delle comunicazioni in un luogo sicuro.</p>
                            </div>
                        </div>
                        <div className="col d-flex align-items-start">
                            <div className="me-3">
                                <span className="material-symbols-outlined feature-icon">calendar_month</span>
                            </div>
                            <div>
                                <h3 className="fs-4">Pianificazione automatizzata delle attività</h3>
                                <p>Imposta e automatizza attività ricorrenti come i turni di pulizia per garantire che la tua casa sia sempre ben curata.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div className="container">
                    <div className="p-5 mb-4 bg-light rounded-3 text-center">
                        <div className="container-fluid py-5">
                            <h1 className="display-5 fw-bold">Pronto a semplificare la gestione della tua casa?</h1>
                            <p className="fs-5 text-muted">Iscriviti ora e scopri un nuovo livello di organizzazione e tranquillità.
                            </p>
                            <Link to="/Register" className="btn btn-primary btn-lg">Inizia Ora</Link>
                        </div>
                    </div>
                </div>
            </main>

            <Footer />

        </>
    )
}