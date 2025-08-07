import { post } from "../http/axios";
const prefix = "/notifications/";

export const getNotifications = async (obj = {}) => {
    const objData = {
        ...obj,
    };

    const url = prefix + "lists";
    const data = objData;

    return post(url, data)
        .then((response) => {
            return response;
        })
        .catch((error) => {
            console.error("HTTPS Request Error [lists]", error);
            return error;
        });
};
