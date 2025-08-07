import React from "react";

import { DataTableCommonProps } from "@/utils/types";

// header
export const Header = ({ children, className = "" }: DataTableCommonProps) => {
  return (
    <thead className={`bg-[#f4f4f5] text-[#333] ${className}`}>
      {children}
    </thead>
  );
};

export const HeadTr = ({ children, className = "" }: DataTableCommonProps) => {
  return <tr className={className}>{children}</tr>;
};

export const Th = ({ children, className = "" }: DataTableCommonProps) => {
  return (
    <th
      className={`px-4 py-3 text-sm font-semibold border-b border-[#979797] ${className}`}
    >
      {children}
    </th>
  );
};

// body
export const TBody = ({ children, className = "" }: DataTableCommonProps) => {
  return <tbody className={className}>{children}</tbody>;
};

export const BodyTr = ({ children, className = "" }: DataTableCommonProps) => {
  return (
    <tr className={`hover:bg-gray-100 transition ${className}`}>{children}</tr>
  );
};

export const Td = ({ children, className = "" }: DataTableCommonProps) => {
  return (
    <td
      className={`px-4 py-3 text-sm text-[#333] border-b border-[#979797] ${className}`}
    >
      {children}
    </td>
  );
};

// table component
export const Table = ({
  children,
  tableWrapperClassName = "",
  tableClassName = "",
  customHeaderClassName = "",
  customHeadTrClassName = "",
  customThClassName = "",
  customTBodyClassName = "",
  customBodyTrClassName = "",
  customTdClassName = "",
  columns = [],
  data = [],
}: DataTableCommonProps) => {
  return (
    <div
      className={`rounded-lg overflow-hidden border border-[#979797] ${tableWrapperClassName}`}
    >
      <table className={`w-full text-left border-collapse ${tableClassName}`}>
        {columns && columns.length > 0 && (
          <Header className={customHeaderClassName}>
            <HeadTr className={customHeadTrClassName}>
              {columns.map((column, index) => (
                <Th className={customThClassName} key={index}>
                  {column}
                </Th>
              ))}
            </HeadTr>
          </Header>
        )}

        {data && data.length > 0 && (
          <TBody className={customTBodyClassName}>
            {data.map((row, index) => (
              <BodyTr className={customBodyTrClassName} key={index}>
                {Object.values(row).map((value, i) => (
                  <Td className={customTdClassName} key={i}>
                    {value as React.ReactNode}
                  </Td>
                ))}
              </BodyTr>
            ))}
          </TBody>
        )}

        {data.length === 0 && columns.length === 0 ? children : null}
      </table>
    </div>
  );
};
