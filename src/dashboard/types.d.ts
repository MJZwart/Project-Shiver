export interface Prediction {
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

export type NewPrediction = Omit<Prediction, 'createdAt' | 'updatedAt' | 'userId' | 'username' | 'conditionAWinner' | 'bets'>;

export interface Bet {
    createdAt: string,
    confirmedAt: string,
    confirmed: boolean,
    betUsers: BetUser[],
}

export interface BetItem {
    createdAt: string,
    id: number,
    createdBy: string,
    heldBy: string,
    title: string,
    description: string,
    value: number,
}

export interface BetUser {
    createdAt: string,
    userId: number,
    username: string,
    betAmount: number, // Should this be nullable? Not sure we'd want any logic revolving around this being null
    betItem: BetItem | null
    conditionA: boolean,
}