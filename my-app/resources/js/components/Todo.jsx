import React, { useRef, useState, useEffect } from "react";
import TodoItems from "./TodoItems";
import todo_icon from "../../../public/todo_icon.png";

const Todo = () => {
    const inputRef = useRef(null);
    const [todoList, setTodoList] = useState(() => {
        const localData = localStorage.getItem("todos");
        return localData ? JSON.parse(localData) : [];
    });

    useEffect(() => {
        localStorage.setItem("todos", JSON.stringify(todoList));
    }, [todoList]);

    const add = () => {
        const inputText = inputRef.current.value.trim();
        if (inputText === "") return;

        const newTodo = {
            id: Date.now(),
            text: inputText,
            isComplete: false,
        };

        setTodoList((prev) => [...prev, newTodo]);
        inputRef.current.value = "";
    };

    const deleteTodo = (id) => {
        setTodoList((prevTodos) => prevTodos.filter((todo) => todo.id !== id));
    };

    const toggle = (id) => {
        setTodoList((prevTodos) =>
            prevTodos.map((todo) =>
                todo.id === id
                    ? { ...todo, isComplete: !todo.isComplete }
                    : todo
            )
        );
    };

    return (
        <div className="bg-white place-self-center w-11/12 max-w-md flex flex-col p-7 min-h-[500px] rounded-xl">
            {/*-----------------------------title-------------------------------------*/}

            <div className="flex items-center mt-7 gap-2">
                <img src={todo_icon} alt="Todo Icon" className="w-8" />
                <h1 className="text-3xl font-semibold">To-Do List</h1>
            </div>

            {/*-----------------------------input-------------------------------------*/}

            <div className="flex items-center my-7 bg-gray-200 rounded-full">
                <input
                    ref={inputRef}
                    type="text"
                    placeholder="Add your task"
                    className="bg-transparent border-0 outline-none flex-1 h-14 pl-6 pr-2 placeholder:text-slate-600"
                />
                <button
                    onClick={add}
                    className="border-none rounded-full bg-orange-600 w-32 h-14 text-white text-lg font-medium cursor-pointer"
                >
                    ADD+
                </button>
            </div>

            {/*-----------------------------Todo List-------------------------------------*/}

            <div>
                {todoList.map((item, index) => (
                    <TodoItems
                        key={index}
                        id={item.id}
                        text={item.text}
                        isComplete={item.isComplete}
                        deleteTodo={deleteTodo}
                        toggle={toggle}
                    />
                ))}
            </div>
        </div>
    );
};

export default Todo;
