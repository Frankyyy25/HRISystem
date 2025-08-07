import { LeaveApplicationStatusStyle } from "./types";

export const SUPABASE = {
  url: "https://hjdtuqcqvpyhdlsouahm.supabase.co",
  key: "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6ImhqZHR1cWNxdnB5aGRsc291YWhtIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NDQxNjU1MDIsImV4cCI6MjA1OTc0MTUwMn0.Ac0PhXccYHTXoR9fgPDws94tbC5vhEX77d7yZdL_nNs",
} as const;

export const PAGE_LIMIT = 10 as const;

export const MENU_TABS = {
  coffee: 1,
  nonCoffee: 2,
  food: 3,
  snack: 4,
} as const;

export const QTY_ACTION_TYPE = {
  add: 1,
  deduct: 0,
} as const;

export const PAYMENT_METHODS = {
  qr: 1,
  cash: 2,
  card: 3,
  1: "QRIS",
  2: "Cash",
  3: "Card",
} as const;

export const LEAVE_APPLICATION_STATUS = {
  cancelled: 0,
  hrApproval: 1,
  deptHeadApproval: 2,
  cityAdminApproval: 3,
  approved: 4,
  declined: 5,
} as const;

export const LEAVE_REQUEST_APPROVE_TYPE = {
  approve: 1,
  decline: 0,
} as const;

export const LEAVE_APPLICATION_STATUS_STYLE: LeaveApplicationStatusStyle = {
  0: {
    text: "text-black",
    bg: "bg-gray-300", // Neutral/gray
  },
  1: {
    text: "text-black",
    bg: "bg-yellow-200", // Caution/in progress
  },
  2: {
    text: "text-black",
    bg: "bg-yellow-300", // Slightly deeper for distinction
  },
  3: {
    text: "text-black",
    bg: "bg-yellow-400", // Further in progress
  },
  4: {
    text: "text-white",
    bg: "bg-green-500", // Success
  },
  5: {
    text: "text-white",
    bg: "bg-red-500", // Error
  },
};

export const ACCOUNT_TYPES = {
  user: 1, // regular users
  admin: 2, // hr
  headAdmin: 3, // super admin
  deptHead: 4, // department head
} as const;

export const EMP_LEAVE_REQ_LISTS_TYPES = {
  all: "all",
  my: "my",
};
