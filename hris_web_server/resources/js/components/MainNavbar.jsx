import React, { useContext, useEffect, useState } from "react";

import { usePage } from "@inertiajs/inertia-react";
import { Link } from "@inertiajs/inertia-react";
import { Inertia } from "@inertiajs/inertia";

import SearchBar from "./SearchBar";

import navLists from "../../static/main_nav_items_lists.json";

import {
    NotifWrapper,
    NotifItem,
    NotifContent,
    NotifMoreOptions,
} from "./Notifications";

import { NotifContext } from "../contexts/NotifContext";
import { MsgNotifContext } from "../contexts/MessageNotifContext";

import sampleNotifs from "../../static/sample_notifs.json";
import sampleMsgNotifs from "../../static/sample_msg_notifs.json";

import { getNotifications } from "../api/notifs_api";
import { getInboxMessages } from "../api/convo_api";

function MainNavbar(props) {
    const { userSession } = usePage().props;

    const { notifState, setNotifShowState, setNotifData } =
        useContext(NotifContext);

    const { msgNotifState, setMsgNotifShowState, setMsgNotifData } =
        useContext(MsgNotifContext);

    const onNavigateClick = (navItem) => (e) => {
        if (!navItem.is_link) {
            e.preventDefault();
        }

        switch (navItem.name) {
            case "notification":
                onNotifClick();
                break;
            case "message":
                onMessageClick();
                break;
                break;

            default:
                break;
        }
    };

    const onNotifClick = () => {
        const { account_type } = userSession;
        if (account_type == 2) {
            Inertia.visit("/admin/notifications");
        } else {
            setNotifShowState(!notifState.show);
            setMsgNotifShowState(false);
        }
    };

    const onMessageClick = () => {
        setMsgNotifShowState(!msgNotifState.show);
        setNotifShowState(false);
    };

    useEffect(() => {
        if (notifState.show && notifState.data.length === 0) {
            fetchNotifs();
            setNotifData(notifState.data);
        }
    }, [notifState.show]);

    useEffect(() => {
        if (msgNotifState.show && msgNotifState.data.length === 0) {
            fetchInboxMessages();
            setMsgNotifData(msgNotifState.data);
        }
    }, [msgNotifState.show]);

    const fetchNotifs = async () => {
        const objData = {
            target_user_type: userSession.account_type,
            target_id: userSession.user_id,
        };

        const result = await getNotifications(objData);
        if (result.status) {
            if (result.data.length > 0) {
                setNotifData(result.data);
            }
        }
    };

    const fetchInboxMessages = async () => {
        const objData = {
            source_user_id: userSession.user_id,
        };

        const res = await getInboxMessages(objData);
        if (res.status) {
            setMsgNotifData(res.data);
        }
    };

    const onNotifItemClick = (data, type = "notifications") => {
        const { account_type } = userSession;
        if (type === "message") {
            if (account_type == 2) {
                Inertia.visit(`/admin/messages/${data.room_id}`);
            } else {
                Inertia.visit(`/messages/${data.room_id}`);
            }
        }

        setMsgNotifShowState(false);
        setNotifShowState(false);
    };

    return (
        <div className="main-navbar">
            <div className="main-top-navbar">
                <div className="navbar-branding">
                    <img
                        src="/assets/logos/ccc-log-alternate.png"
                        alt="ccc-logo"
                    />
                    <span className="branding-text">
                        CAMPUS COMMUNITY CENTRAL
                    </span>
                </div>

                <SearchBar />

                <div className="navbar-links main-nav">
                    {navLists.map((navItem, index) => {
                        if (
                            userSession.account_type === 3 &&
                            navItem.name === "notification"
                        ) {
                            return null;
                        }

                        return (
                            <Link
                                key={index}
                                className="nav-link"
                                href={navItem.link}
                                onClick={onNavigateClick(navItem)}
                            >
                                <img
                                    src={navItem.icon}
                                    alt={navItem.title}
                                    className="nav-link-icon"
                                    draggable="false"
                                />
                            </Link>
                        );
                    })}

                    <Link className="nav-link logout" href="/logout">
                        <img
                            src="/assets/icons/logout_icon.png"
                            alt="logout icon"
                            className="nav-link-icon"
                            draggable="false"
                        />
                    </Link>
                </div>
            </div>

            {notifState.show && (
                <NotifWrapper>
                    {notifState.data.map((notif, index) => (
                        <NotifItem key={index}>
                            <NotifContent
                                title={notif.notif_title}
                                msg={notif.notif_body}
                            />

                            <NotifMoreOptions
                                onClick={() => console.log("oten")}
                            />
                        </NotifItem>
                    ))}
                </NotifWrapper>
            )}

            {msgNotifState.show && (
                <NotifWrapper>
                    {msgNotifState.data.map((notif, index) => (
                        <NotifItem
                            key={index}
                            onNotifItemClick={() =>
                                onNotifItemClick(notif, "message")
                            }
                        >
                            <NotifContent
                                title={
                                    notif.organization_id != null
                                        ? notif.organization_name
                                        : notif.full_name
                                }
                                msg={notif.message_content}
                            />

                            <NotifMoreOptions
                                onClick={() => console.log("oten")}
                            />
                        </NotifItem>
                    ))}
                </NotifWrapper>
            )}
        </div>
    );
}

export default MainNavbar;
