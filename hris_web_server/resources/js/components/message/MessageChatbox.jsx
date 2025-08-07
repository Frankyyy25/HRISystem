import React, { useRef, useState } from "react";

import { TextField, InputAdornment } from "@mui/material";
import Icon from "../Icon";

function MessageChatbox({
    message,
    setMessage = () => {},
    onSendMessage = () => {},
    onSendFileMessage = () => {},
    onEmojiClick = () => {},
}) {
    const fileInputRef = useRef(null);
    const audioInputRef = useRef(null);

    const searchBarStyle = {
        "& .MuiOutlinedInput-root": {
            borderRadius: "28px",
            border: "none",
            "& fieldset": {
                border: "none",
            },
            "&:hover fieldset": {
                border: "none",
            },
            "&.Mui-focused fieldset": {
                border: "none",
            },
        },
    };
    const imageAndVideoOnly = "imageVideo";
    const audioOnly = "audio";

    const [file, setFile] = useState(null);

    const onSend = () => {
        onSendMessage();
    };

    const onSelectFile = (fileType) => {
        if (fileType == imageAndVideoOnly) {
            fileInputRef.current.click();
        }

        if (fileType == audioOnly) {
            audioInputRef.current.click();
        }
    };

    const handleFileChange = (event) => {
        const file = event.target.files[0];
        if (file) {
            setFile(file);
            onSendFileMessage(file);
        }
    };

    return (
        <div className="message-chat-box">
            <div className="chat-box-left">
                <span
                    className="chat-box-option"
                    onClick={() => onSelectFile(imageAndVideoOnly)}
                >
                    <Icon type="AddCircle" />
                </span>

                <span className="chat-box-option" onClick={onEmojiClick}>
                    <Icon type="Mood" />
                </span>
            </div>

            <div className="chat-box-right">
                <TextField
                    value={message}
                    onChange={(e) => setMessage(e.target.value)}
                    variant="outlined"
                    className="chat-box-input"
                    placeholder="Tt"
                    sx={searchBarStyle}
                    InputProps={{
                        endAdornment: (
                            <InputAdornment
                                position="end"
                                onClick={() => onSelectFile(audioOnly)}
                            >
                                <div className="eye-password">
                                    <Icon type="Mic" />
                                </div>
                            </InputAdornment>
                        ),
                    }}
                    onKeyDown={(e) => {
                        if (e.key === "Enter") {
                            onSend();
                        }
                    }}
                />
            </div>

            <input
                type="file"
                ref={fileInputRef}
                style={{ display: "none" }}
                onChange={handleFileChange}
                accept="image/*,video/*"
            />

            <input
                type="file"
                ref={audioInputRef}
                style={{ display: "none" }}
                onChange={handleFileChange}
                accept="audio/*"
            />
        </div>
    );
}

export default MessageChatbox;
