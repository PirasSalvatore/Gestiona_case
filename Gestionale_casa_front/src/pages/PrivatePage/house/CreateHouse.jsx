import { useState, useEffect } from 'react'
import { useNavigate } from 'react-router-dom';
import { useAuth as Auth } from '../../../context/AuthContext.jsx';
import axios from 'axios';
import axiosClient from '../../../api/axiosClient.js';
import { useHouse } from '../../../context/HouseContex.jsx';

export default function CreateHouse() {
    const [name, setName] = useState('')
    const [address, setAddress] = useState('')
    const [img, setImg] = useState('')
    const { user, reloadUser } = Auth()
    const { house_enviromnent, homeEnviroment } = useHouse();
    const [error, setError] = useState(null)
    const navigate = useNavigate()
    const [tenants, setTenants] = useState([{}])

    useEffect(() => {
        house_enviromnent();
    }, []);


    const handleSubmit = (e) => {
        e.preventDefault()

        const formData = new FormData(e.currentTarget)

        formData.append('owner_id', user.id)

        axiosClient.post('/api/houses/sign-upload', { filename: img.name, content_type: img.type })
            .then((response) => {
                console.log(response.data);

                const { upload_url, public_url } = response.data
                // Upload dell'immagine al servizio di storage
                formData.append('img', public_url)
                delete upload_url.headers['Host']

                axios.put(upload_url.url, img, {
                    headers: {
                        'Content-Type': img.type,
                        ...upload_url.headers,
                    },
                }).then((response) => {

                    // Handle success (e.g., show a success message, redirect, etc.)
                    axiosClient.post('/api/houses', formData)
                        .then((res) => {
                            if (res.status === 201) {
                                reloadUser();
                                navigate('/dashboard', { replace: true });
                            }
                        })
                        .catch((error) => {
                            setError(error.message)
                            console.log(error.message);
                        })

                })
                    .catch((error) => {
                        setError(error.message)
                        console.log(error);
                    })

            })
            .catch((error) => {
                setError(error.message)
                console.log(error);
            })

    }

    const handleTenantChange = (index, key, value) => {
        setTenants(prev =>
            prev.map((tenant, i) => (i === index ? { ...tenant, [key]: value } : tenant))
        )
    }

    const addTenant = () => {
        setTenants(prev => [...prev, { first_name: '', last_name: '', email: '', phone: '' }])
    }

    const removeTenant = index => {
        setTenants(prev => prev.filter((_, i) => i !== index))
    }

    if (!homeEnviroment) {
        return (
            <div className="d-flex min-vh-100 align-items-center justify-content-center">
                <div className="spinner-border" role="status">
                    <span className="visually-hidden">Loading...</span>
                </div>
            </div>
        )
    }

    return (
        <div className="container py-4">
            <h1 className="mb-4">Crea casa</h1>

            <form className="row g-3 border-2 border-dark-subtle shadow-lg p-4" onSubmit={handleSubmit} encType="multipart/form-data">

                <div className="col-12">
                    <label className="form-label fw-semibold" htmlFor="name">
                        Nome
                    </label>
                    <input
                        id="name"
                        className="form-control form-control-lg border-2 border-dark-subtle shadow-sm"
                        value={name}
                        onChange={(e) => setName(e.target.value)}
                        placeholder="Es. Casa Ruggiero-Russo"
                        name='name'
                        required
                    />
                </div>

                <div className="col-12">
                    <label className="form-label fw-semibold" htmlFor="address">
                        Indirizzo
                    </label>
                    <textarea
                        id="address"
                        className="form-control form-control-lg border-2 border-dark-subtle shadow-sm"
                        rows={1}
                        value={address}
                        name='address'
                        onChange={(e) => setAddress(e.target.value)}
                        placeholder="Via, città, CAP"
                        required
                    />
                </div>

                <div className="col-12">
                    <label className="form-label fw-semibold" htmlFor="img">
                        Immagine della casa
                    </label>
                    <input
                        id="img"
                        type="file"
                        className="form-control form-control-lg border-2 border-dark-subtle shadow-sm"
                        accept="image/*"
                        onChange={(e) => setImg(e.target.files[0])}
                    />
                </div>

                <div className="col-12 d-flex flex-wrap gap-3">
                    <label className="form-label d-block col-12">Seleziona gli ambienti della casa:</label>
                    {homeEnviroment?.map((env) => (
                        <div key={env.id} className="col-2 form-check form-check-inline border-2 border-dark-subtle">
                            <input className="form-check-input" type="checkbox" id={`home_environment:${env.id}`}
                                name="home_environments[]" value={env.id} />
                            <label className="form-check-label" htmlFor={`home_environment:${env.id}`}>
                                {env.name}
                            </label>
                        </div>
                    ))}
                </div>

                <div className="col-12">
                    <label className="form-label fw-semibold d-block">Inquilini</label>
                    {tenants.map((tenant, index) => (
                        <div key={index} className="row g-3 align-items-end mb-3">
                            <div className="col-md-3">
                                <label className="form-label" htmlFor={`tenant-first-${index}`}>Nome</label>
                                <input
                                    id={`tenant-first-${index}`}
                                    className="form-control border-2 border-dark-subtle shadow-sm"
                                    value={tenant.first_name}
                                    onChange={e => handleTenantChange(index, 'first_name', e.target.value)}
                                    name={`tenants[${index}][first_name]`}
                                    required
                                />
                            </div>
                            <div className="col-md-3">
                                <label className="form-label" htmlFor={`tenant-last-${index}`}>Cognome</label>
                                <input
                                    id={`tenant-last-${index}`}
                                    className="form-control border-2 border-dark-subtle shadow-sm"
                                    value={tenant.last_name}
                                    onChange={e => handleTenantChange(index, 'last_name', e.target.value)}
                                    name={`tenants[${index}][last_name]`}
                                    required
                                />
                            </div>
                            <div className="col-md-3">
                                <label className="form-label" htmlFor={`tenant-email-${index}`}>Email</label>
                                <input
                                    id={`tenant-email-${index}`}
                                    type="email"
                                    className="form-control border-2 border-dark-subtle shadow-sm"
                                    value={tenant.email}
                                    onChange={e => handleTenantChange(index, 'email', e.target.value)}
                                    name={`tenants[${index}][email]`}
                                    required
                                />
                            </div>
                            <div className="col-md-2">
                                <label className="form-label" htmlFor={`tenant-phone-${index}`}>Telefono</label>
                                <input
                                    id={`tenant-phone-${index}`}
                                    className="form-control border-2 border-dark-subtle shadow-sm"
                                    value={tenant.phone}
                                    onChange={e => handleTenantChange(index, 'phone', e.target.value)}
                                    name={`tenants[${index}][phone]`}
                                />
                            </div>
                            <div className="col-md-1 text-end">
                                <button
                                    type="button"
                                    className="btn btn-outline-danger"
                                    onClick={() => removeTenant(index)}
                                    aria-label="Rimuovi inquilino"
                                >
                                    &times;
                                </button>
                            </div>
                        </div>
                    ))}
                    <button type="button" className="btn btn-outline-primary" onClick={addTenant}>
                        Aggiungi inquilino
                    </button>
                </div>


                <div className="col-12">
                    {error && <div className="alert alert-danger" role="alert">{error}</div>}
                </div>

                <div className="col-12">
                    <button className="btn btn-primary" type="submit">
                        Salva
                    </button>
                </div>
            </form>
        </div>
    )
}