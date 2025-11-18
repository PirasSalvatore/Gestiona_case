import { configureStore } from '@reduxjs/toolkit'
import houseReducer from '../features/houseSlice'
import authReducer from '../features/authSlice'

export const store = configureStore({
    reducer: {
        auth: authReducer,
        house: houseReducer,
    }
})