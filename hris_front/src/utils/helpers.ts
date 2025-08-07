import Swal, { SweetAlertIcon } from "sweetalert2";
import { LoginAuthResponse, UsersData } from "@/utils/types";
import { ACCOUNT_TYPES } from "@/utils/constants";

interface FileUploadConfig {
  acceptedTypes?: string[];
}

const defaultAcceptedTypes = ["image/jpeg", "image/png", "image/gif"];

export function handleFileUpload(
  config: FileUploadConfig = {},
  onFileSelected: (base64String: string) => void
): void {
  const acceptedTypes = config.acceptedTypes || defaultAcceptedTypes;

  const inputElement = document.createElement("input");
  inputElement.type = "file";
  inputElement.accept = acceptedTypes.join(",");
  inputElement.style.display = "none";

  inputElement.addEventListener("change", (event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];

    if (!file) return;

    const reader = new FileReader();

    reader.onload = () => {
      const base64String = reader.result as string;
      onFileSelected(base64String);

      // Cleanup
      document.body.removeChild(inputElement);
    };

    reader.readAsDataURL(file);
  });

  document.body.appendChild(inputElement);
  inputElement.click();
}

export const formDataToObject = (
  formData: FormData
): Record<string, FormDataEntryValue> => {
  const objData = Object.fromEntries(formData.entries());

  return objData;
};

export const formatDate = (rawDate: string) => {
  const date = new Date(rawDate);
  const options: Intl.DateTimeFormatOptions = { month: "short" };
  const month = new Intl.DateTimeFormat("en-US", options).format(date);
  const day = String(date.getDate()).padStart(2, "0");
  const year = date.getFullYear();

  let hours = date.getHours();
  const minutes = String(date.getMinutes()).padStart(2, "0");
  const ampm = hours >= 12 ? "PM" : "AM";
  hours = hours % 12 || 12;

  return `${month}. ${day}, ${year} ${hours}:${minutes} ${ampm}`;
};

export const formatTwoDecimalPlace = (value: number) => {
  return value.toFixed(2);
};

export const genUniqueId = () => {
  return Math.floor(Math.random() * 1000000);
};

export const formatDateStr = (date: Date): string => {
  const formatted = date.toLocaleString("en-US", {
    month: "short", // "Apr"
    day: "2-digit", // "20"
    year: "numeric", // "2025"
    hour: "2-digit", // "08"
    minute: "2-digit", // "51"
    second: "2-digit", // "32"
    hour12: true, // "AM"/"PM"
  });

  return formatted.replace(",", "");
};

/**
 * @description Add the currency symbol to the amount
 * @param amount - The amount to format
 * @returns The formatted amount with the currency symbol
 */
export const formatAmount = (amount: number | string): string => {
  const formatter = new Intl.NumberFormat("en-US", {
    style: "currency",
    currency: "USD",
  });

  return formatter.format(amount as number);
};

export const generateRandomPassword = (length = 12) => {
  const consonants = "bcdfghjkmnpqrstvwxyz";
  const vowels = "aeiou";
  const digits = "23456789";
  const symbols = "!@#$%&*";

  let password = "";

  for (let i = 0; i < Math.floor(length / 2); i++) {
    password += consonants.charAt(
      Math.floor(Math.random() * consonants.length)
    );
    password += vowels.charAt(Math.floor(Math.random() * vowels.length));
  }

  const extras = digits + symbols;
  while (password.length < length) {
    password += extras.charAt(Math.floor(Math.random() * extras.length));
  }

  password = password
    .split("")
    .map((char) => {
      if (/[a-z]/.test(char) && Math.random() < 0.4) {
        return char.toUpperCase();
      }
      return char;
    })
    .sort(() => 0.5 - Math.random())
    .join("");

  return password;
};

export const swal = (
  text: string = "Something went wrong!",
  status?: boolean
): void => {
  const icon: SweetAlertIcon = status ? "success" : "error";

  Swal.fire({
    icon,
    text,
  });
};

export const swal_confirm = async (
  text: string = "Do you want to save the changes?",
  message: string = ""
): Promise<boolean> => {
  const result = await Swal.fire({
    title: text,
    text: message,
    showCancelButton: true,
    confirmButtonText: "Continue",
    cancelButtonColor: "#ff0000",
    confirmButtonColor: "#007dff",
  });

  return result.isConfirmed;
};

export const getCommonPayload = (): LoginAuthResponse | null => {
  const key = "users_data";
  const usersData = localStorage.getItem(key);

  return usersData ? JSON.parse(usersData) : null;
};

export const customFormData = (
  form: HTMLFormElement,
  includeCommonPayload: boolean = false
): FormData => {
  const formData = new FormData(form);
  if (includeCommonPayload) {
    const commonPayload = getCommonPayload();
    if (commonPayload) {
      Object.entries(commonPayload).forEach(([key, value]) => {
        formData.append(key, value);
      });
    }
  }

  return formData;
};

export const getAccountType = () => {
  const key = "users_data";
  const value = localStorage.getItem(key);

  const usersData = value ? JSON.parse(value) : null;

  return usersData?.account_type;
};

export const getSuperAccounts =
  (): (typeof ACCOUNT_TYPES)[keyof typeof ACCOUNT_TYPES][] => {
    return [
      ACCOUNT_TYPES.admin,
      ACCOUNT_TYPES.deptHead,
      ACCOUNT_TYPES.headAdmin,
    ];
  };

export const reloadPage = (
  delay: number = 2500,
  destroySession: boolean = false,
  redirectUrl: string | null = null
): void => {
  setTimeout(() => {
    if (destroySession) {
      localStorage.removeItem("users_data");
    }

    if (redirectUrl) {
      window.location.replace(redirectUrl);
      return;
    }

    window.location.reload();
  }, delay);
};

export const getLocalUsersData = (): UsersData | null => {
  const key = "users_data";
  const value = localStorage.getItem(key);

  try {
    if (!value || value === "undefined") return null;
    return JSON.parse(value);
  } catch (error) {
    console.error("Invalid JSON in users_data:", error);
    return null;
  }
};
