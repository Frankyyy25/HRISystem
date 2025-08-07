"use client";

import React, { useEffect } from "react";
import { X } from "lucide-react";
import Image from "next/image";

import { ImageModalProps } from "@/utils/types";

const ImageModal: React.FC<ImageModalProps> = ({
  src,
  isOpen = true,
  onClose = () => {},
  alt = "Image preview",
}) => {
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
        {/* Close Button */}
        <button
          onClick={onClose}
          className="absolute z-51 top-3 right-3 cursor-pointer text-gray-700 hover:text-black"
        >
          <X size={24} />
        </button>

        {/* Image */}
        <div className="w-full h-[80vh]">
          <Image src={src} alt={alt} objectFit="contain" fill={true} />
        </div>
      </div>
    </div>
  );
};

export default ImageModal;
