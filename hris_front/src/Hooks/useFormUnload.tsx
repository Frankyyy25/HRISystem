import { useState, useEffect } from "react";

export const useFormUnload = (): [(dirty: boolean) => void, boolean] => {
  const [isDirty, setIsDirty] = useState<boolean>(false);

  useEffect(() => {
    const handleBeforeUnload = (event: BeforeUnloadEvent): string => {
      if (isDirty) {
        event.preventDefault();
        event.returnValue = "";
        return "";
      }
      return "";
    };

    window.addEventListener("beforeunload", handleBeforeUnload);

    return () => {
      window.removeEventListener("beforeunload", handleBeforeUnload);
    };
  }, [isDirty]);

  return [setIsDirty, isDirty];
};
