import React, { useState, useEffect, useContext } from "react";

import { usePage } from "@inertiajs/inertia-react";
import { Inertia } from "@inertiajs/inertia";

import MainLayout from "../../Layouts/MainLayout";

import MessageInbox from "../../components/message/MessageInbox";
import MessageHeader from "../../components/message/MessageHeader";
import MessageThread from "../../components/message/MessageThread";
import MessageChatbox from "../../components/message/MessageChatbox";
import ProfileDetails from "../../components/organization/ProfileDetails";
import EmojisLists from "../../components/EmojisLists";

import {
    getConvoThreadlist,
    getConvoLastMessage,
    getInboxMessages,
    sendMessage,
    getConvoRoomID,
    getMessageDetails,
} from "../../api/convo_api";
import { uploadFileMessage } from "../../api/content_file_api";

import { SocketContext } from "../../contexts/SocketContext";
import { determineFileType } from "../../configs/global_helpers";

function Messages(props) {
    const { socket, room, joinRoom, leaveRoom } = useContext(SocketContext);

    const { data, target_user_id, has_room, room_id, userSession } =
        usePage().props;

    const [profileData, setProfileData] = useState(null);

    const [inboxMessages, setInboxMessages] = useState(null);
    const [currentRoom, setCurrentRoom] = useState(room_id);
    const [thread, setThread] = useState(null);
    const [peer, setPeer] = useState(null);

    const [targetUserId, setTargetUserId] = useState(target_user_id);
    const [message, setMessage] = useState("");

    const [emojiState, setEmojiState] = useState(false);

    useEffect(() => {
        if (has_room) {
            fetchThreadList();
        }

        fetchInboxMessages();
        setProfileData(data);
    }, []);

    useEffect(() => {
        if (socket && currentRoom) {
            joinRoom(currentRoom);
        }

        if (socket) {
            socket.on("new_message", (data) => {
                fetchInboxMessages();
                fetchLastMessage(data.data);
            });
        }
    }, [socket]);

    const fetchLastMessage = async (data) => {
        setThread((prev) => [...prev, data]);
    };

    const fetchInboxMessages = async () => {
        const objData = {
            source_user_id: userSession.user_id,
        };

        const res = await getInboxMessages(objData);
        if (res.status) {
            setInboxMessages(res.data);
        }
    };

    const fetchThreadList = async (obj = {}) => {
        const objData = {
            source_user_id: userSession.user_id,
            target_user_id,
            ...obj,
        };

        const res = await getConvoThreadlist(objData);
        if (res.status) {
            setThread(res.thread);
            setPeer(res.peer);
        }
    };

    const onSelectMessage = async (data) => {
        fetchThreadList({
            target_user_id: data.recipient_id,
        });

        const result = await getConvoRoomID({
            source_user_id: userSession.user_id,
            target_user_id: data.recipient_id,
        });

        setTargetUserId(data.recipient_id);

        if (result) {
            leaveRoom(currentRoom);

            joinRoom(result.room_id);
            setCurrentRoom(result.room_id);
            Inertia.visit(`/admin/messages/${result.room_id}`, {
                preserveState: true,
                replace: true,
            });
        }
    };

    const onSendMessage = (obj = {}) => {
        const objData = {
            target_user_id: targetUserId,
            source_user_id: userSession.user_id,
            source_user_type: userSession.account_type,
            message_content: message,
            room_id: currentRoom,
            ...obj,
        };

        sendMessage(objData);
        setMessage("");
    };

    const onSendFileMessage = async (file = null) => {
        const file_type = determineFileType(file);
        const objData = {
            message_file: file,
            file_type,
        };

        const res = await uploadFileMessage(objData);
        if (res.status) {
            onSendMessage({
                content_id: res.file_id,
                message_type: 1,
                file_type,
            });
        }
    };

    const onSelectEmoji = (emoji) => {
        setMessage((prev) => prev + emoji);
    };

    const onEmojiClick = () => {
        setEmojiState(!emojiState);
    };

    return (
        <MainLayout>
            <div className="message-container">
                <div className="message-header">
                    <h1>Conversation</h1>
                </div>

                <div className="message-body">
                    {profileData && (
                        <ProfileDetails
                            showStats={true}
                            showSendMsg={false}
                            data={profileData}
                            className="mt-0"
                        />
                    )}
                    {inboxMessages && (
                        <MessageInbox
                            items={inboxMessages}
                            className="admin-message-inbox"
                            onSelectMessage={onSelectMessage}
                        />
                    )}

                    {thread && (
                        <div className="message-chat">
                            <MessageHeader data={peer} />

                            <div className="message-chat">
                                {thread.length > 0 && (
                                    <MessageThread
                                        data={thread}
                                        userSession={userSession}
                                    />
                                )}

                                <MessageChatbox
                                    message={message}
                                    setMessage={setMessage}
                                    onSendMessage={onSendMessage}
                                    onSendFileMessage={onSendFileMessage}
                                    onEmojiClick={onEmojiClick}
                                />
                            </div>
                        </div>
                    )}
                </div>

                {emojiState && <EmojisLists onSelectEmoji={onSelectEmoji} />}
            </div>
        </MainLayout>
    );
}

export default Messages;
