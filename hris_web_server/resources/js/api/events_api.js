import { post } from "../http/axios";
const prefix = "/events/";
import { toFormData } from "../configs/global_helpers";

export const getEventsLists = async (obj = {}) => {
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

export const getEventsDetails = async (obj = {}) => {
    const objData = {
        ...obj,
    };

    const url = prefix + "details";
    const data = objData;

    return post(url, data)
        .then((response) => {
            return response;
        })
        .catch((error) => {
            console.error("HTTPS Request Error [details]", error);
            return error;
        });
};

export const getEventComments = async (obj = {}) => {
    const objData = {
        ...obj,
    };

    const url = prefix + "comments-lists";
    const data = objData;

    return post(url, data)
        .then((response) => {
            return response;
        })
        .catch((error) => {
            console.error("HTTPS Request Error [comments-lists]", error);
            return error;
        });
};

export const onEventReaction = async (obj = {}) => {
    const objData = {
        ...obj,
    };

    const url = prefix + "event-react";
    const data = objData;

    return post(url, data)
        .then((response) => {
            return response;
        })
        .catch((error) => {
            console.error("HTTPS Request Error [event-react]", error);
            return error;
        });
};

export const onJoinEvent = async (obj = {}) => {
    const objData = {
        ...obj,
    };

    const url = prefix + "join-event";
    const data = objData;

    return post(url, data)
        .then((response) => {
            return response;
        })
        .catch((error) => {
            console.error("HTTPS Request Error [join-event]", error);
            return error;
        });
};

export const onCreateCommentEvent = async (obj = {}) => {
    const objData = {
        ...obj,
    };

    const url = prefix + "create-comment";
    const data = objData;

    return post(url, data)
        .then((response) => {
            return response;
        })
        .catch((error) => {
            console.error("HTTPS Request Error [create-comment]", error);
            return error;
        });
};

export const getEventCommentDetails = async (obj = {}) => {
    const objData = {
        ...obj,
    };

    const url = prefix + "comment-details";
    const data = objData;

    return post(url, data)
        .then((response) => {
            return response;
        })
        .catch((error) => {
            console.error("HTTPS Request Error [comment-details]", error);
            return error;
        });
};

export const createEventPost = async (obj = {}) => {
    const objData = {
        ...obj,
    };

    const url = prefix + "create-event";
    const data = toFormData(objData);

    return post(url, data)
        .then((response) => {
            return response;
        })
        .catch((error) => {
            console.error("HTTPS Request Error [comment-details]", error);
            return error;
        });
};
