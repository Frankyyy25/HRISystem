import React from "react";

import { usePage } from "@inertiajs/inertia-react";
import { Inertia } from "@inertiajs/inertia";

import { createConvo } from "../api/convo_api";

function ChatHeadIcon(props) {
    const { userSession } = usePage().props;

    const onSendMessage = async () => {
        const objData = {
            source_user_id: userSession.user_id,
            convo_type: 2,
        };

        const res = await createConvo(objData);
        if (res.status) {
            Inertia.visit(res.redirect);
        }
    };

    return (
        <span className="chat-head-admin" onClick={onSendMessage}>
            <img
                draggable="false"
                src="/assets/icons/message_chat_icon.png"
                alt="message_chat_icon"
            />
        </span>
    );
}

export default ChatHeadIcon;
