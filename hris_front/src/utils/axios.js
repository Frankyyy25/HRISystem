import axios from "axios";
const api_url = process.env.NEXT_PUBLIC_API_URL;
const base_url = api_url + "api/";

export const post = async (Url, data, headers = {}) => {
  const url = base_url + Url;

  console.log("--START SENDING POST REQUEST--");
  console.log("URL => ", url);
  console.log("DATA => ", JSON.stringify(data));
  console.log("HEADERS => ", headers);

  return await axios
    .post(url, data, headers)
    .then((response) => {
      console.log("RESPONSE => ", response.data);
      return response.data;
    })
    .catch((error) => {
      console.error("HTTPS Request Error => ", JSON.stringify(error));
      return {
        status: false,
        message: error.message || "An error occurred",
      };
    })
    .finally(() => {
      console.log("--END SENDING POST REQUEST--");
    });
};

export const get = async (Url) => {
  const url = base_url + Url;
  return await axios
    .get(url)
    .then((response) => {
      return response.data;
    })
    .catch((error) => {
      console.error("HTTPS Request Error => ", JSON.stringify(error));
      return error.response.data;
    });
};

const exports = {
  post,
  get,
};

export default exports;
