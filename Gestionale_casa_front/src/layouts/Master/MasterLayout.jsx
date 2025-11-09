import { Outlet } from 'react-router-dom'
import './MasterLayout.css'

import Aside from '../../components/Aside/Aside.jsx'

export default function MasterLayout() {
    return (
        <div className='d-flex'>

            <Aside />

            <Outlet />

        </div>

    )
}
