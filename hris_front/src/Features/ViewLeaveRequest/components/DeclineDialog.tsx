"use client";
import React from "react";

import { DeclineDialogProps } from "../types";

import DialogButton from "@/Components/DialogButton";
import InputWrapper from "@/Components/InputWrapper";
import InputLabel from "@/Components/InputLabel";
import TextArea from "@/Components/TextArea";

function DeclineDialog({
  setDeclineReason = () => {},
  onCancel = () => {},
  onConfirm = () => {},
}: DeclineDialogProps) {
  return (
    <div className="fixed inset-0 flex items-center justify-center bg-white/30 backdrop-blur-xs z-[100]">
      <div className="w-full max-w-lg bg-white shadow-lg border-1 border-[#FED2E2] shadow-[#FED2E2] rounded-lg p-2">
        <h3 className="font-bold text-lg capitalize">decline leave request</h3>
        <div className="p-1 text-[15px]">
          <InputWrapper>
            <InputLabel>Specify reason for decline</InputLabel>
            <TextArea onChange={(value) => setDeclineReason?.(value)} />
          </InputWrapper>
        </div>
        <div className="mt-2 flex flex-row items-center justify-end gap-3">
          <DialogButton customClassName="!bg-[#5078f9]" onClick={onConfirm}>
            Continue
          </DialogButton>

          <DialogButton customClassName="bg-red-500" onClick={onCancel}>
            Cancel
          </DialogButton>
        </div>
      </div>
    </div>
  );
}

export default DeclineDialog;
