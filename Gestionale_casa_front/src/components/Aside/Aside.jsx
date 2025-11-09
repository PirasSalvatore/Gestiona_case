import './Aside.css';
import { useAuth } from '../../context/AuthContext';
import { Link, NavLink, useLocation } from 'react-router-dom';
import { useEffect, useState } from 'react';

export default function Aside() {
    const { user } = useAuth();

    return (

        <aside className="d-flex flex-column flex-shrink-0 p-3 border-end sidebar">
            <NavLink
                to="/dashboard"
                end
                className={({ isActive }) =>
                    `d-flex align-items-center mb-4 text-decoration-none text-body ${isActive ? 'active' : ''}`
                }
            >
                <div className="d-flex align-items-center justify-content-center me-3"
                    style={{ width: '40px', height: '40px', backgroundColor: 'var(--bs-primary-bg-subtle)', borderRadius: '0.5rem' }}>
                    <span className="material-symbols-outlined text-primary fs-4">other_houses</span>
                </div>
                <span className="fs-4 fw-bold">Gesanal</span>
            </NavLink>

            <ul className="nav nav-pills flex-column mb-auto">
                <li className="nav-item mb-1">
                    <NavLink
                        to="/dashboard"
                        end
                        className={({ isActive }) =>
                            `nav-link text-body d-flex align-items-center gap-3 py-2 ${isActive ? 'active' : ''}`
                        }
                    >
                        <span className="material-symbols-outlined">
                            house
                        </span>
                        Case
                    </NavLink>
                </li>
                <li className="nav-item mb-1">
                    {/* creare le spese! common_expense */}
                    <NavLink className="nav-link text-body d-flex align-items-center gap-3 py-2"
                        end
                        to="">
                        <span className="material-symbols-outlined">receipt_long</span>
                        Spese
                    </NavLink>
                </li>
                <li className="nav-item mb-1">
                    {/* creare le spese delle utenze */}
                    <NavLink className="nav-link text-body d-flex align-items-center gap-3 py-2"
                        end
                        to="">
                        <span className="material-symbols-outlined">
                            receipt
                        </span>
                        Utenze
                    </NavLink>
                </li>
                <li className="nav-item mb-1">
                    <NavLink className="nav-link text-body d-flex align-items-center gap-3 py-2"
                        end
                        to="">
                        <span className="material-symbols-outlined">
                            cleaning_services
                        </span>
                        Turni di pulizia
                    </NavLink>
                </li>
            </ul>
            {/* menu basso dell'aside */}
            <div className="mt-auto">
                <ul className="nav nav-pills flex-column">
                    <li className="nav-item mb-1">
                        <NavLink className="nav-link text-body d-flex align-items-center gap-3 py-2"
                            end
                            to="">
                            <span className="material-symbols-outlined">settings</span>
                            Settings
                        </NavLink>
                    </li>
                </ul>
                <hr />
                <div className="d-flex align-items-center">
                    <Link to="/profile" className="d-flex align-items-center text-decoration-none text-body">
                        <div className="profile-img me-3" data-alt="Profile picture of John Doe"
                            style={{ backgroundImage: 'url("https://lh3.googleusercontent.com/aida-public/AB6AXuAyVqizJynrS9sUDZeD-FK1EXw1bBmEbIBL_z5zpQ0QRXnhsGdWIhEAZOORK-bsG9cPYypDJLxx9RzitrTapl4lsaqzm5aUfn0PSubEIMFyABEo3SQOt7Y3XbDRbuYhEV-BwUUDuYKPVWFnM38gQ7un1hGjxbesusI1vVtSf6af5hz7RigWdJCiE541ToAyT2IIkIg7rtBjyLg_wfTpDDgSu7lcQWNFjtRdBfzr--hcMHDEySsjJ7xp-Q279vw5y8mb7n2Z80Rxkisg")' }}>
                        </div>
                        <div>
                            <h6 className="mb-0 fw-semibold">{user.name}</h6>
                            <small className="text-body-secondary">{/* {user.role} da realizzare l'uso dei ruoli! */}</small>
                        </div>
                    </Link>
                </div>
            </div>

        </aside>


    )
}
