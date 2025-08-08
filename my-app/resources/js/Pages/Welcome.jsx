import React from "react";
import Todo from "../components/Todo";
import { Link } from "@inertiajs/react";

const Welcome = ({ posts }) => {
    return (
        <>
            <div className=" py-4 min-h-screen">
                {posts.map((post) => (
                    <div key={post.id}>
                        <h1>{post.title}</h1>
                        <p>{post.content}</p>
                    </div>
                ))}

                <Link
                    href="/post/create"
                    className="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full cursor-pointer"
                >
                    新規投稿
                </Link>
            </div>
            <div>
                {posts.map((post) => (
                    <>
                        <div
                            key={post.id}
                            className="overflow-hidden shadow-lg rounded-lg h-90 w-60 md:w-80 cursor-pointer m-auto shadow-md"
                        >
                            <Link
                                href="{{route('post.show',['post' => $post])}}"
                                className="w-full block h-full"
                            >
                                <img
                                    alt="blog photo"
                                    src="https://picsum.photos/200"
                                    className="max-h-40 w-full object-cover"
                                />
                                <div className="bg-white w-full p-4">
                                    <p className="text-gray-800 text-xl font-medium mb-2">
                                        {post.title}
                                    </p>
                                    <p className="text-gray-600 font-light text-md">
                                        {post.body}
                                    </p>
                                </div>
                            </Link>
                        </div>
                        <Link
                            key={post.id}
                            className="text-green-700 hover:text-white border border-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2 w-36"
                            href="{{route('post.edit',['post'=> $post])}}"
                        >
                            編集する
                        </Link>
                    </>
                ))}
            </div>
        </>
    );
};

export default Welcome;

/*import { useEffect } from "react";

const Welcome = () => {
    useEffect(() => {
        console.log("Welcome Page mounted");
    }, []);

    return <h1>Welcome Inertia.js</h1>;
};

export default Welcome;
*/
