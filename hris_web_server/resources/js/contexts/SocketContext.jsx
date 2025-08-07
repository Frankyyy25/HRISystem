import React, { createContext, useEffect, useState } from "react";
import { io } from "socket.io-client";

export const SocketContext = createContext();

export const SocketProvider = ({ children }) => {
    const [socket, setSocket] = useState(null);
    const [room, setRoom] = useState(null);
    const [joinRoomState, setJoinRoomState] = useState(false);

    useEffect(() => {
        const newSocket = io("http://localhost:8000");
        socketInit(newSocket);

        return () => newSocket.disconnect();
    }, []);

    const joinRoom = (room_name) => {
        if (!socket) return;

        socket.emit("join_room", { room_name });

        setRoom(room_name);

        console.info("---SOCKET: JOIN ROOM---", room_name);
    };

    const leaveRoom = (room_name) => {
        if (!socket) return;

        socket.emit("leave_room", { room_name });

        setRoom(null);

        console.info("---SOCKET: LEAVE ROOM---", room_name);
    };

    const socketInit = (newSocket) => {
        newSocket.on("connect", () => {
            console.log("Socket connected", newSocket.id);
            setSocket(newSocket);
        });

        newSocket.on("connect_error", (error) => {
            console.log("Connection error", error);
        });

        newSocket.on("disconnect", () => {
            console.log("Socket disconnected");
        });
    };

    const exports = {
        socket,
        room,

        joinRoom,
        leaveRoom,
    };
    return (
        <SocketContext.Provider value={exports}>
            {children}
        </SocketContext.Provider>
    );
};
