import Hidden from "../auth/Hidden.vue";
import Login from "../auth/Login.vue";
import Register from "../auth/Register.vue";
import NumberGoUp from "../components/NumberGoUp.vue";
import Dashboard from "../dashboard/Dashboard.vue";
import NewPrediction from "../dashboard/predictions/NewPrediction.vue";
import PredictionDetails from "../dashboard/predictions/PredictionDetails.vue";
import Wallet from "../dashboard/wallet/Wallet.vue";

export const routes = [
    {
        path: '/',
        component: Dashboard,
        meta: {
            auth: true,
        },
    },
    {
        path: '/register',
        component: Register,
    },
    {
        path: '/login',
        component: Login,
    },
    {
        path: '/dashboard',
        component: Dashboard,
        meta: {
            auth: true,
        }
    },  
    { 
        path: '/predict',
        component: NewPrediction,
        meta: {
            auth: true,
        }
    },
    {
        path: '/prediction/:id',
        component: PredictionDetails,
        meta: {
            auth: true,
        },
    },
    {
        path: '/wallet',
        component: Wallet,
        meta: {
            auth: true,
        },
    },
];