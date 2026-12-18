export interface Prediction {
    id: number,
    createdAt: string,
    updatedAt: string,
    userId: number,
    username: string,
    title: string,
    description: string,
    conditionA: string,
    conditionB: string,
    deadline: string,
    conditionAWinner: boolean | null,
    bets: Bet[],
}

export type NewPrediction = Omit<Prediction, 'id' | 'createdAt' | 'updatedAt' | 'userId' | 'username' | 'conditionAWinner' | 'bets'>;

export interface Bet {
    createdAt: string,
    confirmedAt: string,
    confirmed: boolean,
    betUsers: BetUser[],
}

export interface BetUser {
    createdAt: string,
    userId: number,
    username: string,
    betAmount: number,
    conditionA: boolean,
    // betItem
}