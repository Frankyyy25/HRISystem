import React from "react";
import { ConfirmDialogProps } from "@/utils/types";
import DialogButton from "@/Components/DialogButton";

function ConfirmDialog({
  title,
  message,
  showCancelButton = true,
  cancelButtonText = "Cancel",
  showConfirmButton = true,
  confirmButtonText = "OK",
  onCancel = () => {},
  onConfirm = () => {},
}: ConfirmDialogProps) {
  return (
    <div className="fixed inset-0 flex items-center justify-center bg-white/30 backdrop-blur-xs z-[100]">
      <div className="w-full max-w-lg bg-white shadow-lg border-1 border-[#FED2E2] shadow-[#FED2E2] rounded-lg p-2">
        <h3 className="font-bold text-lg capitalize">{title}</h3>
        <div className="p-1 text-[15px]">{message}</div>
        <div className="mt-2 flex flex-row items-center justify-end gap-3">
          {showCancelButton && (
            <DialogButton customClassName="bg-red-500" onClick={onCancel}>
              {cancelButtonText}
            </DialogButton>
          )}

          {showConfirmButton && (
            <DialogButton customClassName="!bg-[#5078f9]" onClick={onConfirm}>
              {confirmButtonText}
            </DialogButton>
          )}
        </div>
      </div>
    </div>
  );
}

export default ConfirmDialog;
