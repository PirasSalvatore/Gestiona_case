import { createContext, useContext, useState } from "react";
import axiosClient from "../api/axiosClient";

const HouseContext = createContext();

export function HouseProvider({ children }) {

    const [house, setHouse] = useState(null);
    const [homeEnviroment, setHomeEnviroment] = useState(null);

    const house_enviromnent = async () => {
        try {
            const res = await axiosClient.get("/api/home-environments")
            setHomeEnviroment(res.data)
        } catch (error) {
            console.error("Errore caricando gli ambienti:", error)
            setHomeEnviroment([])
        }
    };

    const houseDetail = async (houseId) => {
        if (!house) {
            try {
                const res = await axiosClient.get(`/api/houses/${houseId}`)
                setHouse(res.data);
                console.log('Dettagli casa caricati con successo:', res.data);
            } catch (error) {
                console.error("Errore caricando i dettagli della casa:", error)
                setHouse(null);
            }
        }
    };

    return (
        <HouseContext.Provider value={{ homeEnviroment, house_enviromnent, house, houseDetail }}>
            {children}
        </HouseContext.Provider>
    );
}

export const useHouse = () => useContext(HouseContext);