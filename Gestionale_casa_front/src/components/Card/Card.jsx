import { Link } from "react-router-dom";


/* 
address: "Via Vincenza 20\nMoretti umbro, 70865 Ragusa (LE)"
created_at: "2025-11-04T09:23:02.000000Z"
id: 2
name: "casa Ruggiero-Russo e figli"
owner_id: 2
tenants_count:2
updated_at: "2025-11-04T09:23:02.000000Z"
*/

export default function Card({ home }) {
    const { name, address, tenants_count, signed_image_url } = home;

    return (

        <Link className="card h-100 text-decoration-none text-body" to={`/house/details/${home.id}`}>

            <div className="card-img-top-wrapper d-flex align-items-center justify-content-center bg-light p-4">
                {signed_image_url ? (
                    <img
                        src={signed_image_url}
                        alt={name}
                        className="card-img-top"
                    />
                ) : (
                    <span className="material-symbols-outlined" style={{ fontSize: '10rem' }}>
                        home
                    </span>
                )}
            </div>

            <div className="card-body">

                <div className="d-flex justify-content-between align-items-start mb-2">
                    <h5 className="card-title fw-bold mb-0">{name.toUpperCase()}</h5>
                    {/* 
                    da complettare:
                    se ci sono pagamenti in sospeso o azioni da fare mostrare questo badge
                    <span className="badge text-bg-warning d-flex align-items-center gap-1">
                        <span className="material-symbols-outlined" style={{ fontSize: '1rem' }}>error</span>
                        Action Required
                    </span> */}
                </div>

                <div className="d-flex gap-3 text-body-secondary flex-wrap">

                    <div className="col-12 d-flex align-items-center gap-1">
                        <span className="material-symbols-outlined" style={{ fontSize: '1.1rem' }}>
                            explore_nearby
                        </span>
                        <small>Indirizzo: {address}</small>
                    </div>

                    <div className="col-12 d-flex align-items-center gap-1">
                        <span className="material-symbols-outlined" style={{ fontSize: '1.1rem' }}>group</span>
                        <small>{tenants_count} Inquilini</small>
                    </div>

                </div>

            </div>
        </Link>
    );
}