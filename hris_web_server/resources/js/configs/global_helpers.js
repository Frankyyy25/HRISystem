import Swal from "sweetalert2";

export const swal = (text = "Something went wrong!", status) => {
    Swal.fire({
        icon: status ? "success" : "error",
        text: text,
    });
};

export const swal_confirm = async (
    text = "Do you want to save the changes?"
) => {
    return await Swal.fire({
        title: text,
        showCancelButton: true,
        confirmButtonText: "Continue",
        cancelButtonColor: "#ff0000",
        confirmButtonColor: "#007dff",
    }).then((result) => {
        /* Read more about isConfirmed, isDenied below */
        if (result.isConfirmed) {
            return true;
        }
    });
};

export const validateObj = (obj) => {
    for (const key in obj) {
        if (obj[key] === null || obj[key] === "") {
            delete obj[key];
        }
    }

    return obj;
};

export const clearObj = (obj) => {
    for (const key in obj) {
        obj[key] = null;
    }

    return obj;
};

export const getCurrentMonth = () => {
    const date = new Date();
    return date.getMonth() + 1;
};

export const getCurrentYear = () => {
    const date = new Date();
    return date.getFullYear();
};

export const getCurrentDay = () => {
    const date = new Date();
    return date.getDate();
};

export const getBase64 = (file, callback) => {
    const reader = new FileReader();

    reader.onload = function (event) {
        const base64String = event.target.result;
        callback(base64String);
    };

    reader.readAsDataURL(file);
};

export const truncateText = (text, maxLength = 100) => {
    if (text.length <= maxLength) {
        return text;
    }
    return text.substring(0, maxLength) + "...";
};

/**
 *
 * @description delay a function execution
 * @param callback callback callable function
 * @param int ms delay in milliseconds - default is 3 secs
 * @returns void
 */
export const delay = (callback, ms = 3000) => {
    const time = setTimeout(() => {
        callback();

        clearTimeout(time);
    }, ms);
};

export const objectToArrayOfObjects = (obj = null) => {
    if (!obj) {
        return [];
    }

    return Object.entries(obj).map(([key, value]) => {
        return { key, value };
    });
};

export const toFormData = (obj) => {
    const formData = new FormData();
    const keys = Object.keys(obj);
    const values = Object.values(obj);

    for (let i = 0; i <= keys.length; i++) {
        if ((keys[i] && values[i]) !== undefined) {
            formData.append(keys[i], values[i]);
        }
    }

    return formData;
};

export const getDateTimeSeparator = (datetime, type = "date") => {
    try {
        const splittedDateTime = datetime.split("|");
        if (type === "date") {
            return splittedDateTime[0];
        }

        return splittedDateTime[1];
    } catch (error) {
        return datetime;
    }
};

export const previewImage = (image) => {
    const windowFeatures =
        "width=600,height=400,top=100,left=100,toolbar=no,location=no,status=no,menubar=no,scrollbars=no,resizable=yes";
    window.open(image, "_blank", windowFeatures);
};

export const timeAgo = (givenTime) => {
    // Parse the given date-time into a Date object
    const givenDate = new Date(givenTime);

    // Get the current date and time
    const currentDate = new Date();

    // Calculate the difference in milliseconds
    const differenceInMillis = currentDate - givenDate;

    // Convert milliseconds to minutes
    const minutesAgo = Math.floor(differenceInMillis / (1000 * 60));

    // Check if the difference is greater than or equal to 24 hours
    if (minutesAgo >= 1440) {
        const daysAgo = Math.floor(minutesAgo / 1440);
        return daysAgo === 1 ? `${daysAgo} Day` : `${daysAgo} Days`;
    } else {
        return `${minutesAgo} mins`;
    }
};

export const filterByID = (array, id) => {
    return array.filter((item) => item.id === id);
};

export const determineFileType = (file) => {
    const fileType = file.type;

    if (fileType.startsWith("image/")) {
        return 1; // Image
    } else if (fileType.startsWith("video/")) {
        return 2; // Video
    } else if (fileType.startsWith("audio/")) {
        return 3; // Audio
    } else {
        return 0; // Other or unknown type
    }
};

export default {
    swal,
    swal_confirm,
    validateObj,
    clearObj,
    getCurrentMonth,
    getCurrentYear,
    getCurrentDay,
    getBase64,
    truncateText,
    delay,
    objectToArrayOfObjects,
    toFormData,
    getDateTimeSeparator,
    previewImage,
    timeAgo,
    filterByID,
    determineFileType,
};
