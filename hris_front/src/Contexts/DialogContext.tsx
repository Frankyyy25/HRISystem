"use client";
import React, { createContext, useContext, useState } from "react";
import ConfirmDialog from "@/Components/ConfirmDialog";

type DialogContextType = {
  showDialog: boolean;
  setShowDialog: (state: boolean) => void;
  dialogTitle: string;
  setDialogTitle: (title: string) => void;
  dialogMessage: string;
  setDialogMessage: (message: string) => void;
  showCancelButton: boolean;
  setShowCancelButton: (state: boolean) => void;
  cancelButtonText: string;
  setCancelButtonText: (text: string) => void;
  showConfirmButton: boolean;
  setShowConfirmButton: (state: boolean) => void;
  confirmButtonText: string;
  setConfirmButtonText: (text: string) => void;
  onCancel: (callback?: () => void) => void;
  onConfirm: (callback?: () => void) => void;
  customClassName: string;
  setCustomClassName: (className: string) => void;
  onCancelCallback: (() => void) | null;
  onConfirmCallback: (() => void) | null;
  setOnCancelCallback: (callback: (() => void) | null) => void;
  setOnConfirmCallback: (callback: (() => void) | null) => void;
};

const DialogContext = createContext<DialogContextType | undefined>(undefined);
export const DialogProvider = ({ children }: { children: React.ReactNode }) => {
  const [showDialog, setShowDialog] = useState(false);
  const [dialogTitle, setDialogTitle] = useState("");
  const [dialogMessage, setDialogMessage] = useState("");
  const [showCancelButton, setShowCancelButton] = useState(true);
  const [cancelButtonText, setCancelButtonText] = useState("Cancel");
  const [showConfirmButton, setShowConfirmButton] = useState(true);
  const [confirmButtonText, setConfirmButtonText] = useState("OK");
  const [customClassName, setCustomClassName] = useState("");
  const [onCancelCallback, setOnCancelCallback] = useState<(() => void) | null>(
    null
  );
  const [onConfirmCallback, setOnConfirmCallback] = useState<
    (() => void) | null
  >(null);

  const onCancel = () => {
    if (onCancelCallback) {
      onCancelCallback();
    }

    setShowDialog(false);
  };

  const onConfirm = () => {
    if (onConfirmCallback) {
      onConfirmCallback();
    }

    setShowDialog(false);
  };

  const exports = {
    showDialog,
    setShowDialog,
    dialogTitle,
    setDialogTitle,
    dialogMessage,
    setDialogMessage,
    showCancelButton,
    setShowCancelButton,
    cancelButtonText,
    setCancelButtonText,
    showConfirmButton,
    setShowConfirmButton,
    confirmButtonText,
    setConfirmButtonText,
    onCancel,
    onConfirm,
    customClassName,
    setCustomClassName,
    onCancelCallback,
    setOnCancelCallback,
    onConfirmCallback,
    setOnConfirmCallback,
  };
  return (
    <DialogContext.Provider value={exports}>
      {children}

      {showDialog && (
        <ConfirmDialog
          title={dialogTitle}
          message={dialogMessage}
          showCancelButton={showCancelButton}
          cancelButtonText={cancelButtonText}
          showConfirmButton={showConfirmButton}
          confirmButtonText={confirmButtonText}
          onCancel={onCancel}
          onConfirm={onConfirm}
          customClassName={customClassName}
        />
      )}
    </DialogContext.Provider>
  );
};

export const useDialogContext = () => {
  const context = useContext(DialogContext);
  if (!context) {
    throw new Error("useDialogContext must be used within a DialogProvider");
  }
  return context;
};
