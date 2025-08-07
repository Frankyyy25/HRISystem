"use client";

import React, { useEffect } from "react";
import { X, ExternalLink, Trash2 } from "lucide-react";

import { OtherFilesModalProps } from "../types";
import { useAddEmployee } from "../hooks/useAddEmployee";

function OtherFilesModal({
  data,
  isOpen = true,
  onClose = () => {},
}: OtherFilesModalProps) {
  const { onDeleteOtherFiles } = useAddEmployee();

  useEffect(() => {
    const handleKeyDown = (e: KeyboardEvent) => {
      if (e.key === "Escape") {
        onClose();
      }
    };

    if (isOpen) {
      document.addEventListener("keydown", handleKeyDown);
    }

    return () => {
      document.removeEventListener("keydown", handleKeyDown);
    };
  }, [isOpen, onClose]);

  if (!isOpen) return null;

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm">
      <div className="relative max-w-3xl w-full mx-4 bg-white rounded-lg shadow-lg overflow-hidden">
        <button
          onClick={onClose}
          className="absolute z-51 top-3 right-3 cursor-pointer text-gray-700 hover:text-black"
        >
          <X size={24} />
        </button>

        <div className="w-full h-[80vh] p-2">
          <h2 className="text-lg font-semibold text-center">Other Files</h2>
          <div className="flex flex-col gap-3">
            {data?.map((file, index) => (
              <div
                key={index}
                className="flex flex-row justify-between items-center"
              >
                <a
                  key={index}
                  className="flex items-center gap-3 p-3 hover:underline hover:text-blue-500 cursor-pointer"
                  target="_blank"
                  rel="noopener noreferrer"
                  href={file.file_name}
                >
                  <span className="text-sm">{file.file_name}</span>
                  <ExternalLink className="text-blue-500" size={16} />
                </a>

                <button
                  onClick={() => onDeleteOtherFiles(file.file_id)}
                  className="cursor-pointer text-red-500 mr-2"
                  title="Delete File"
                  type="button"
                >
                  <Trash2 size={16} />
                </button>
              </div>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
}

export default OtherFilesModal;
