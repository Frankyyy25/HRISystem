import { post } from "../http/axios";
const prefix = "/conversation/";

import { toFormData } from "../configs/global_helpers";

export const createConvo = async (obj = {}) => {
    const objData = {
        ...obj,
    };

    const url = prefix + "create-convo";
    const data = objData;

    return post(url, data)
        .then((response) => {
            return response;
        })
        .catch((error) => {
            console.error("HTTPS Request Error [create-convo]", error);
            return error;
        });
};

export const getConvoThreadlist = async (obj = {}) => {
    const objData = {
        ...obj,
    };

    const url = prefix + "threadlist";
    const data = objData;

    return post(url, data)
        .then((response) => {
            return response;
        })
        .catch((error) => {
            console.error("HTTPS Request Error [threadlist]", error);
            return error;
        });
};

export const getConvoLastMessage = async (obj = {}) => {
    const objData = {
        ...obj,
    };

    const url = prefix + "latest-message";
    const data = objData;

    return post(url, data)
        .then((response) => {
            return response;
        })
        .catch((error) => {
            console.error("HTTPS Request Error [latest-message]", error);
            return error;
        });
};

export const getInboxMessages = async (obj = {}) => {
    const objData = {
        ...obj,
    };

    const url = prefix + "inbox";
    const data = objData;

    return post(url, data)
        .then((response) => {
            return response;
        })
        .catch((error) => {
            console.error("HTTPS Request Error [inbox]", error);
            return error;
        });
};

export const sendMessage = async (obj = {}) => {
    const objData = {
        ...obj,
    };

    const url = prefix + "send-message";
    const data = toFormData(objData);

    return post(url, data)
        .then((response) => {
            return response;
        })
        .catch((error) => {
            console.error("HTTPS Request Error [send-message]", error);
            return error;
        });
};

export const getConvoRoomID = async (obj = {}) => {
    const objData = {
        ...obj,
    };

    const url = prefix + "get-room-id";
    const data = objData;

    return post(url, data)
        .then((response) => {
            return response;
        })
        .catch((error) => {
            console.error("HTTPS Request Error [get-room-id]", error);
            return error;
        });
};

export const getMessageDetails = async (obj = {}) => {
    const objData = {
        ...obj,
    };

    const url = prefix + "message-details";
    const data = objData;

    return post(url, data)
        .then((response) => {
            return response;
        })
        .catch((error) => {
            console.error("HTTPS Request Error [message-details]", error);
            return error;
        });
};
