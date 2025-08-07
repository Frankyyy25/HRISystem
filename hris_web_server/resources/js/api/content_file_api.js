import { post } from "../http/axios";
const prefix = "/files/";

import { toFormData } from "../configs/global_helpers";

export const uploadFileMessage = async (obj = {}) => {
    const objData = {
        ...obj,
    };

    const url = prefix + "message_upload";
    const data = toFormData(objData);

    return post(url, data)
        .then((response) => {
            return response;
        })
        .catch((error) => {
            console.error("HTTPS Request Error [message_upload]", error);
            return error;
        });
};
