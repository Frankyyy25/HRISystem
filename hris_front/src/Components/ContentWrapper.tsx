type Props = {
  children?: React.ReactNode;
  customClassName?: string;
};

export const MainWrapper = ({ children }: Props) => {
  return <div className="w-full pb-5">{children}</div>;
};

export const WrapperTitle = ({ children }: Props) => {
  return (
    <h3 className="text-center font-bold capitalize text-xl">{children}</h3>
  );
};

export const WrapperContent = ({ children, customClassName = "" }: Props) => {
  return <div className={`mt-3 p-2 ${customClassName}`}>{children}</div>;
};
