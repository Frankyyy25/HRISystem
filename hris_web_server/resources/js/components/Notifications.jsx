import React from "react";

import Icon from "./Icon";

export const NotifWrapper = ({ children }) => {
    return (
        <div className="notifs-wrapper">
            <div className="notifs-list">{children}</div>
        </div>
    );
};

export const AdminNotifWrapper = ({ children }) => {
    return (
        <div className="admin-notifs-wrapper">
            <div className="notifs-list">{children}</div>
        </div>
    );
};

export const NotifItem = ({ children, onNotifItemClick = () => {} }) => {
    return (
        <div className="notifs-item" onClick={onNotifItemClick}>
            {children}
        </div>
    );
};

export const NotifContent = ({ title, msg, className = "" }) => {
    return (
        <div className="notifs-item-left">
            <div className="notifs-icon-wrapper">
                <Icon type="Category" className="notifs-icon" />
            </div>
            <div className={`notif-content ${className}`}>
                <p className="notif-content-title">{title}</p>
                <p className="notif-content-msg">{msg}</p>
            </div>
        </div>
    );
};

export const NotifMoreOptions = ({ onClick = () => {} }) => {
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
    NotifItem,
    NotifContent,
    NotifMoreOptions,
    AdminNotifWrapper,
};
