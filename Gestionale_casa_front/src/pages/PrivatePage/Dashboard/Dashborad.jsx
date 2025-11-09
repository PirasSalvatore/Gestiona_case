import './Dashboard.css'
import { useAuth as Auth } from '../../../context/AuthContext.jsx';
import Card from '../../../components/Card/Card.jsx';
import { Link } from 'react-router-dom';

export default function Dashboard() {

    const { user } = Auth();

    console.log(user);

    return (

        <main className="main-content p-4 mb-4">
            <div className="container-fluid">
                <div className="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <h1 className="h2 fw-bold mb-0">Le mie Case! </h1>
                    <Link to="/create-house" className="btn btn-primary d-flex align-items-center gap-2">
                        <span className="material-symbols-outlined">add</span>
                        Aggiungi Nuova Casa
                        {/* creare pagina create house */}
                    </Link>
                </div>

                <div className="row g-4 mt-4">

                    {user.homes.map(home => (
                        <div className="col-sm-6 col-lg-4 col-xl-3" key={home.id}>
                            <Card home={home} />
                        </div>
                    ))}

                </div>
            </div>
        </main>

    )
}