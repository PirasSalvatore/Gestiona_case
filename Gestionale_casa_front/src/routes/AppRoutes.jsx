import { useEffect } from 'react'
import { Routes, Route, Navigate } from 'react-router-dom'
import { useSelector, useDispatch } from 'react-redux'
import { fetchCurrentUser } from '../features/authSlice.js'
import MasterLayout from '../layouts/Master/MasterLayout.jsx'
import HomePage from '../pages/PublicPage/HomePage/HomePage.jsx'
import Login from '../pages/PublicPage/Login.jsx'
import Register from '../pages/PublicPage/Register.jsx'
import Dashboard from '../pages/PrivatePage/Dashboard/Dashborad.jsx'
import Profile from '../pages/PrivatePage/Profile.jsx'
import CreateHouse from '../pages/PrivatePage/house/CreateHouse.jsx'
import HouseDetails from '../pages/PrivatePage/house/HouseDetails.jsx'

export default function AppRoutes() {
    const dispatch = useDispatch();
    const status = useSelector((state) => state.auth.status)
    const user = useSelector((state) => state.auth.current)

    useEffect(() => {
        if (status === 'idle') {
            dispatch(fetchCurrentUser())
        }
    }, [dispatch, status])


    //console.log('Current user in AppRoutes:', user);

    const isAuthenticated = Boolean(user)

    if (status === 'loading') {
        return <div>Loading...</div>
    }

    return (
        <Routes>
            {!isAuthenticated && (
                <>
                    <Route path="/" element={<HomePage />} />
                    <Route path="/login" element={<Login />} />
                    <Route path="/register" element={<Register />} />
                </>
            )}

            {isAuthenticated && (
                <Route element={<MasterLayout />}>
                    <Route path="/dashboard" element={<Dashboard />} />
                    <Route path="/create-house" element={<CreateHouse />} />
                    <Route path="/house/details/:houseId" element={<HouseDetails />} />
                    <Route path="/profile" element={<Profile />} />
                </Route>
            )}

            <Route path="*" element={<Navigate to={isAuthenticated ? '/dashboard' : '/'} replace />} />
        </Routes>
    )
}