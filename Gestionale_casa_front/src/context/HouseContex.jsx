import { createContext, useContext, useState, useEffect } from "react";
import axiosClient from "../api/axiosClient";

const HouseContext = createContext();

export function HouseProvider({ children }) {

    const [houses, setHouses] = useState([]);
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


    return (
        <HouseContext.Provider value={{ homeEnviroment, house_enviromnent }}>
            {children}
        </HouseContext.Provider>
    );
}

export const useHouse = () => useContext(HouseContext);