import {DateTime} from 'luxon';

export const toLocaleString = (date: string) => {
    return DateTime.fromSQL(date).toFormat('dd LLL yyyy - hh:mm');
}

export const getTimeFromNow = (date: string) => {
    const dateTime = DateTime.fromSQL(date);
    const diff = dateTime.diffNow(['days', 'hours', 'minutes']).mapUnits(value => Math.round(value));
    return diff.toHuman({listStyle: 'long'});
}