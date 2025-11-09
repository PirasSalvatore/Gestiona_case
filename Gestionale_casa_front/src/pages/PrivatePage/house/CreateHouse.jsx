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
    const { user, } = Auth()
    const { house_enviromnent, homeEnviroment } = useHouse();
    const [error, setError] = useState(null)
    const navigate = useNavigate()

    useEffect(() => {
        house_enviromnent();
    }, []);


    const handleSubmit = (e) => {
        e.preventDefault()

        const formData = new FormData()

        formData.append('name', name)
        formData.append('address', address)
        formData.append('owner_id', user.id)

        axiosClient.post('/api/houses/sign-upload', { filename: img.name, content_type: img.type })
            .then((response) => {
                console.log(response.data);

                const { upload_url, public_url } = response.data
                // Upload dell'immagine al servizio di storage
                formData.append('img', public_url)

                axios.put(upload_url.url, img, {
                    headers: {
                        'Content-Type': img.type,
                        ...upload_url.headers,
                    },
                }).then((response) => {
                    // Handle success (e.g., show a success message, redirect, etc.)
                    axiosClient.post('/api/houses', formData)
                        .then(() => {
                            navigate('/dashboard', { replace: true })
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

            })
            .catch((error) => {
                setError(error.message)
                console.log(error);
            })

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
                    {/* da inserire parte per inserire nuovi inquilini */}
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