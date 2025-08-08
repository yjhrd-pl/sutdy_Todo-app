import React from "react";
import Todo from "../components/Todo";

const Detail = ({ posts }) => {
    return (
        <>
            <div key={post.id} className="grid grid-cols-1 gap-4 my-4">
                <div className="overflow-hidden shadow-lg rounded-lg h-90 w-60 md:w-80 cursor-pointer m-auto shadow-md">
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
                </div>
            </div>
            <div className="grid grid-cols-2">
                <div className="justify-self-center mb-4">
                    <Link
                        className="text-green-700 hover:text-white border border-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2 w-36"
                        href="{{ route('post.edit', ['post'=>$post]) }}"
                        // className="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full cursor-pointer"
                    >
                        編集する
                    </Link>
                </div>
                <div className="justify-self-center mb-6">
                    <form
                        action="{{route('post.delete',['post'=> $post])}}"
                        method="POST"
                    >
                        @csrf
                        <button
                            type="submit"
                            className="text-white hover:text-red bg-red-500 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-white font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2 w-36"
                            href=""
                        >
                            投稿を削除
                        </button>
                    </form>
                </div>
            </div>
        </>
    );
};

export default Detail;
