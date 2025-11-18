import { useParams } from 'react-router-dom';
import { useEffect } from 'react';
import { useDispatch, useSelector } from 'react-redux';

import { fetchHouse } from '../../../features/houseSlice';

export default function HouseDetails() {
    const { houseId } = useParams();
    const dispatch = useDispatch();
    const { current: house, status } = useSelector((state) => state.house);

    useEffect(() => {
        if (houseId) dispatch(fetchHouse(houseId));
    }, [houseId, dispatch]);

    if (status === 'loading') return <div>Caricamento…</div>;
    if (!house) return <div>Nessuna casa trovata</div>;

    //console.log(house);

    return (
        <div className="container py-4">
            <h1 className="text-center">{house.name.toUpperCase()}</h1>
            <h5 className="text-center">{house.address}</h5>
        </div>
    );
}