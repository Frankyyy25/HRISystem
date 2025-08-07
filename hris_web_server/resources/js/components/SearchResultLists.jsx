import React from "react";

import Icon from "./Icon";

export const NotifWrapper = ({ children }) => {
    return (
        <div className="notifs-wrapper">
            <div className="notifs-list">{children}</div>
        </div>
    );
};

export const ResultWrapper = ({ children }) => {
    return (
        <div className="search-result-wrapper">
            <div className="notifs-list">{children}</div>
        </div>
    );
};

export const ResultItem = ({ children, onResultClick = () => {} }) => {
    return (
        <div className="search-result-item" onClick={onResultClick}>
            {children}
        </div>
    );
};

export const ResultContent = ({
    title,
    msg,
    className = "",
    img = "/assets/icons/profile_account_icon.png",
}) => {
    return (
        <div className="notifs-item-left">
            <div className="search-result-icon-wrapper">
                <img src={img} alt="image" className="notifs-icon" />
            </div>
            <div className={`notif-content ${className}`}>
                <p className="notif-content-title">{title}</p>
                <p className="notif-content-msg">{msg}</p>
            </div>
        </div>
    );
};

export const ResultMoreOptions = ({ onClick = () => {} }) => {
    return (
        <div className="notifs-item-right">
            <Icon
                type="MoreVert"
                className="notifs-more-icon"
                onClick={onClick}
            />
        </div>
    );
};

export default {
    NotifWrapper,
    ResultItem,
    ResultContent,
    ResultMoreOptions,
    ResultWrapper,
};
