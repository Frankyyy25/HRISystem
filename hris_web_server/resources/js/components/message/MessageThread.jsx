import React, { useRef, useEffect } from "react";

import { delay } from "../../configs/global_helpers";

function MessageThread({ data = [], userSession }) {
    const threadListRef = useRef(null);

    useEffect(() => {
        if (threadListRef.current) {
            delay(() => {
                threadListRef.current.scrollTop =
                    threadListRef.current.scrollHeight;
            }, 500);
        }
    }, [data]);

    const BubbleSender = ({ thread }) => {
        return (
            <div className="thread-item sender">
                <img
                    src="/assets/icons/category_icon.png"
                    alt="sender profile pic"
                    className="sender-profile-image"
                />

                <div className="thread-message-bubble sender">
                    {thread.message_type == 1 && (
                        <p>{thread.message_content}</p>
                    )}

                    {thread.message_type == 2 && (
                        <VideoMessage thread={thread} />
                    )}

                    {thread.message_type == 3 && (
                        <ImageMessage thread={thread} />
                    )}

                    {thread.message_type == 4 && (
                        <AudioMessage thread={thread} />
                    )}
                </div>
            </div>
        );
    };

    const BubbleReceiver = ({ thread }) => {
        return (
            <div className="thread-item receiver">
                <div className="thread-message-bubble receiver">
                    {thread.message_type == 1 && (
                        <p>{thread.message_content}</p>
                    )}

                    {thread.message_type == 2 && (
                        <VideoMessage thread={thread} />
                    )}

                    {thread.message_type == 3 && (
                        <ImageMessage thread={thread} />
                    )}

                    {thread.message_type == 4 && (
                        <AudioMessage thread={thread} />
                    )}
                </div>
            </div>
        );
    };

    const ImageMessage = ({ thread }) => {
        return (
            <div className="image-message-container">
                <img src={thread.file_path} alt={thread.message_content} />
            </div>
        );
    };

    const VideoMessage = ({ thread }) => {
        return (
            <div className="image-message-container">
                <video controls={true} src={thread.file_path} />
            </div>
        );
    };

    const AudioMessage = ({ thread }) => {
        return (
            <div className="image-message-container">
                <audio controls={true} src={thread.file_path} />
            </div>
        );
    };

    return (
        <div className="message-thread-container">
            <div className="message-thread-list" ref={threadListRef}>
                {data.map((item, index) => {
                    if (item.sender_id != userSession.user_id) {
                        return <BubbleSender thread={item} key={index} />;
                    }

                    return <BubbleReceiver thread={item} key={index} />;
                })}
            </div>
        </div>
    );
}

export default MessageThread;
